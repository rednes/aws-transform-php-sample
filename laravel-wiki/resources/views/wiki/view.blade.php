@extends('layouts.app')

@section('content')
<div class="page-card">
    <div class="page-card-header">
        <div class="page-meta">
            作成: {{ $created_at }} /
            更新: {{ $updated_at }}
        </div>
        <div class="page-actions">
            <a href="{{ route('wiki.edit', ['id' => $page->id]) }}" class="btn-action btn-edit">
                編集
            </a>
            <a href="{{ route('wiki.destroy', ['id' => $page->id]) }}" class="btn-action btn-delete" onclick="return confirm('このページを削除しますか？');">
                削除
            </a>
        </div>
    </div>
    <div class="page-content">
        {!! nl2br(e($page->content)) !!}
    </div>
</div>
@endsection
