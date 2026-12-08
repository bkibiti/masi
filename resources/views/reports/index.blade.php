@extends("layouts.master")

@section('page_css')
<style>
    .rp-group { font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: #6B7488; margin: 0 0 8px; }
    .rp-card { background: #fff; border: 1px solid #E2E5EC; border-radius: 12px; padding: 16px; display: flex; gap: 16px; align-items: center; height: 100%; }
    .rp-thumb { width: 64px; flex: none; aspect-ratio: 210 / 297; background: #fff; border: 1px solid #D9DCE3; border-radius: 3px; padding: 5px; display: flex; flex-direction: column; gap: 3px; }
    .rp-thumb i { display: block; border-radius: 1px; }
    .rp-title { font-weight: 700; font-size: 1.02rem; color: #1A2358; }
    .rp-desc { font-size: .85rem; color: #6B7488; margin: 2px 0 10px; }
</style>
@endsection

@section('content-title')
    Reports
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item active">Reports</li>
@endsection

@section("content")
<div class="col-12">
    <p class="rp-group">For members</p>
</div>

{{-- One card per report. Add new reports as more cards; group them under headings like the one above. --}}
<div class="col-md-6 col-xl-5 mb-3">
    <div class="rp-card">
        <div class="rp-thumb" aria-hidden="true">
            <i style="height:4px;width:75%;background:#0E1430"></i>
            <i style="height:2px;background:#C4512B"></i>
            <i style="height:7px;background:#E6E9F0"></i>
            <i style="height:4px;background:#0E1430;margin-top:2px"></i>
            <i style="height:22px;background:repeating-linear-gradient(#fff 0 2px,#E6E9F0 2px 3px)"></i>
            <i style="height:4px;background:#0E1430"></i>
            <i style="height:3px;background:#FADCD6"></i>
            <i style="height:14px;background:repeating-linear-gradient(#fff 0 2px,#E6E9F0 2px 3px)"></i>
        </div>
        <div class="flex-grow-1">
            <div class="rp-title mb-2">MASI 2002 Group status</div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('reports.group-status.preview') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i> Preview</a>
                <a href="{{ route('reports.group-status.download') }}" class="btn btn-primary btn-sm"><i class="bi bi-download"></i> Download PDF</a>
            </div>
        </div>
    </div>
</div>
@endsection
