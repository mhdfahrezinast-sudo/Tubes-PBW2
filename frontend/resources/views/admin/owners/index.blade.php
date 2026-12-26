@extends('layouts.admin')

@section('title', 'Pendaftaran Mitra - SobatJalan')

@section('content')
    <style>
        .ow { max-width: 860px; margin: 0 auto; padding: 40px 24px 96px; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--sj-ink); }
        .ow h1 { margin: 0 0 24px; font-size: clamp(1.8rem, 3.4vw, 2.4rem); font-weight: 800; letter-spacing: -0.03em; }
        .ow h2 { margin: 40px 0 14px; font-size: 20px; font-weight: 800; }
        .ow-flash { padding: 12px 14px; margin-bottom: 20px; border-radius: 10px; background: var(--sj-mint-deep); color: #14532d; font-weight: 600; }
        .ow-card { display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; padding: 20px; margin-bottom: 14px; background: #fff; border: 1px solid var(--sj-line); border-radius: 16px; }
        .ow-card strong { display: block; font-size: 18px; }
        .ow-card p { margin: 4px 0 0; font-size: 14px; color: var(--sj-muted); }
        .ow-biz { margin-top: 8px !important; font-size: 15px !important; font-weight: 700; color: var(--sj-ink) !important; }
        .ow-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ow-btn { padding: 10px 20px; border: 0; border-radius: 10px; font: inherit; font-size: 14px; font-weight: 800; cursor: pointer; }
        .ow-ok { background: var(--sj-green); color: var(--sj-on-green); }
        .ow-ok:hover { background: var(--sj-green-hover); }
        .ow-no { background: #fff; color: #991b1b; border: 1px solid #fecaca; }
        .ow-no:hover { background: #fef2f2; }
        .ow-wa { font-size: 14px; font-weight: 700; color: var(--sj-leaf); }
        .ow-tag { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .ow-tag-approved { background: var(--sj-mint-deep); color: #14532d; }
        .ow-tag-rejected { background: #fee2e2; color: #991b1b; }
        .ow-empty { padding: 32px; text-align: center; border: 2px dashed var(--sj-line); border-radius: 16px; color: var(--sj-muted); }
    </style>

    <div class="ow">
        <h1>Pendaftaran mitra</h1>

        @if (session('success'))
            <div class="ow-flash">{{ session('success') }}</div>
        @endif

        <h2>Menunggu persetujuan ({{ $pending->count() }})</h2>

        @forelse ($pending as $owner)
            <div class="ow-card">
                <div>
                    <strong>{{ $owner->name }}</strong>
                    <p class="ow-biz">{{ $owner->business_name }}</p>
                    <p>{{ $owner->email }}</p>
                    <p>{{ $owner->phone }} · mendaftar {{ $owner->created_at->translatedFormat('d F Y') }}</p>
                </div>

                <div class="ow-actions">
                    @if ($owner->phone)
                        <a class="ow-wa" target="_blank" rel="noopener"
                            href="https://wa.me/62{{ ltrim(preg_replace('/^(\+62|62)/', '', $owner->phone), '0') }}">
                            Hubungi lewat WhatsApp
                        </a>
                    @endif

                    <form method="POST" action="{{ route('admin.owners.approve', $owner) }}">
                        @csrf
                        <button type="submit" class="ow-btn ow-ok">Setujui</button>
                    </form>

                    <form method="POST" action="{{ route('admin.owners.reject', $owner) }}"
                        onsubmit="return confirm('Tolak pendaftaran {{ e($owner->name) }}?')">
                        @csrf
                        <button type="submit" class="ow-btn ow-no">Tolak</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="ow-empty">Tidak ada pendaftaran yang menunggu.</div>
        @endforelse

        @if ($reviewed->isNotEmpty())
            <h2>Riwayat terakhir</h2>

            @foreach ($reviewed as $owner)
                <div class="ow-card">
                    <div>
                        <strong>{{ $owner->name }}</strong>
                        <p class="ow-biz">{{ $owner->business_name }}</p>
                        <p>{{ $owner->email }}</p>
                    </div>
                    <div class="ow-actions">
                        <span class="ow-tag ow-tag-{{ $owner->owner_status }}">
                            {{ $owner->owner_status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection