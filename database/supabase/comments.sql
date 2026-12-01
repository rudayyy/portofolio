-- ============================================================
-- Kolom Komentar Portofolio — jalankan di Supabase:
-- Dashboard → SQL Editor → New query → tempel SEMUA isi file ini → Run
-- Aman dijalankan ulang (idempotent).
-- ============================================================

create table if not exists public.comments (
  id          bigint generated always as identity primary key,
  name        text        not null check (char_length(trim(name)) between 2 and 40),
  message     text        not null check (char_length(trim(message)) between 2 and 500),
  is_admin    boolean     not null default false,
  created_at  timestamptz not null default now()
);

create index if not exists comments_created_at_idx on public.comments (created_at desc);

-- Nama tidak boleh berisi tautan (pola umum spam)
do $$ begin
  alter table public.comments
    add constraint comments_name_no_link check (name !~* '(https?://|www\.)');
exception when duplicate_object then null; end $$;

-- ── Row Level Security ──────────────────────────────────────
-- Pengunjung (role "anon") hanya boleh MEMBACA dan MENAMBAH.
-- Tidak ada policy update/delete → komentar tidak bisa diubah/dihapus dari website.
-- Hapus spam / balas sebagai admin lewat Dashboard → Table Editor.
alter table public.comments enable row level security;

drop policy if exists "comments_read"  on public.comments;
drop policy if exists "comments_write" on public.comments;

create policy "comments_read" on public.comments
  for select to anon, authenticated
  using (true);

create policy "comments_write" on public.comments
  for insert to anon, authenticated
  with check (is_admin = false);   -- pengunjung tidak bisa memberi diri sendiri badge admin

-- Hak akses: baca semua kolom, tapi TAMBAH hanya kolom name & message.
-- (id, is_admin, created_at selalu diisi otomatis oleh database → komentar
--  tidak bisa "dipaku" di atas dengan tanggal palsu.)
revoke all on public.comments from anon, authenticated;
grant select on public.comments to anon, authenticated;
grant insert (name, message) on public.comments to anon, authenticated;

-- ── Pengaman anti-spam (berlaku untuk pengunjung, bukan untuk admin di Dashboard) ──
create or replace function public.comments_guard()
returns trigger
language plpgsql
set search_path = public
as $$
begin
  new.name    := trim(new.name);
  new.message := trim(new.message);

  if coalesce(auth.role(), '') in ('anon', 'authenticated') then
    -- maksimal 5 komentar per menit untuk seluruh website (mencegah banjir)
    if (select count(*) from public.comments where created_at > now() - interval '1 minute') >= 5 then
      raise exception 'Terlalu banyak komentar masuk. Coba lagi sebentar lagi.' using errcode = 'P0001';
    end if;
    -- komentar yang persis sama dalam 24 jam ditolak
    if exists (select 1 from public.comments
               where lower(message) = lower(new.message) and created_at > now() - interval '1 day') then
      raise exception 'Komentar yang sama sudah pernah dikirim.' using errcode = 'P0001';
    end if;
    -- maksimal 3 tautan per komentar
    if (select count(*) from regexp_matches(new.message, 'https?://', 'g')) > 3 then
      raise exception 'Komentar berisi terlalu banyak tautan.' using errcode = 'P0001';
    end if;
  end if;

  return new;
end;
$$;

drop trigger if exists comments_guard on public.comments;
create trigger comments_guard
  before insert on public.comments
  for each row execute function public.comments_guard();

-- ── Komentar pertama (opsional) sebagai admin ───────────────
-- Hapus tanda "--" di dua baris berikut kalau ingin langsung ada sapaan dari kamu:
-- insert into public.comments (name, message, is_admin)
-- values ('Rudianto', 'Terima kasih sudah mampir! Silakan tinggalkan komentar atau saran.', true);
