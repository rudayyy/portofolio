-- ============================================================
-- Balasan komentar (AI + persetujuan admin) — jalankan SETELAH comments.sql:
-- Dashboard → SQL Editor → New query → tempel SEMUA isi file ini → Run
-- Aman dijalankan ulang (idempotent). Tidak menghapus data apa pun.
-- ============================================================

-- 1) Balasan menempel di bawah komentar yang dibalas.
--    Pengunjung TIDAK bisa mengisi kolom ini: hak INSERT mereka hanya (name, message),
--    jadi hanya server (secret key) yang bisa membuat balasan.
alter table public.comments
  add column if not exists reply_to bigint references public.comments (id) on delete cascade;

create index if not exists comments_reply_to_idx on public.comments (reply_to);

-- 2) Draf balasan buatan AI. Tertutup total untuk pengunjung:
--    RLS aktif tanpa policy + tanpa grant untuk anon/authenticated.
create table if not exists public.reply_drafts (
  comment_id  bigint      primary key references public.comments (id) on delete cascade,
  category    text        not null default 'review' check (category in ('simple', 'review', 'spam', 'error')),
  draft       text,
  status      text        not null default 'pending' check (status in ('pending', 'auto', 'sent', 'ignored')),
  created_at  timestamptz not null default now(),
  updated_at  timestamptz not null default now()
);

alter table public.reply_drafts enable row level security;
revoke all on public.reply_drafts from anon, authenticated;

-- 3) Hak akses server. Project ini dibuat dengan "Grant API access to new tables
--    automatically" mati, jadi role server (service_role) diberi akses secara eksplisit.
grant select, insert, update on public.comments     to service_role;
grant select, insert, update on public.reply_drafts to service_role;
