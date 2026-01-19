@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <a href="{{ route('wiki.create') }}" class="btn-add">
        + 新しいページを作成
    </a>
</div>

<div class="wiki-card">
    <div class="wiki-card-header">
        <h5>ページ一覧</h5>
        @if ($total > 0)
        <span class="page-count">{{ $total }} ページ</span>
        @endif
    </div>

    @if ($total > 0)
    <ul class="page-list">
        @foreach ($pages as $page)
        <li class="page-item">
            <div class="page-icon">&#128196;</div>
            <div class="page-info">
                <a href="{{ route('wiki.view', ['id' => $page->id]) }}" class="page-title">
                    {{ $page->title }}
                </a>
                <div class="page-meta">
                    更新: {{ date('Y/m/d H:i', $page->updated_at) }}
                </div>
            </div>
            <div class="page-actions">
                <a href="{{ route('wiki.edit', ['id' => $page->id]) }}" class="btn-action btn-edit">
                    編集
                </a>
                <a href="{{ route('wiki.destroy', ['id' => $page->id]) }}" class="btn-action btn-delete" onclick="return confirm('このページを削除しますか？');">
                    削除
                </a>
            </div>
        </li>
        @endforeach
    </ul>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">&#128214;</div>
        <h4>ページがありません</h4>
        <p>「新しいページを作成」ボタンから<br>最初のページを作成しましょう</p>
    </div>
    @endif
</div>
@endsection
