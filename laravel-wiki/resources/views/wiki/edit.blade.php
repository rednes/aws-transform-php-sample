@extends('layouts.app')

@section('content')
<div class="form-card">
    <h2>ページ情報を編集</h2>
    <form method="post" action="{{ route('wiki.update', ['id' => $page->id]) }}">
        @csrf
        <div class="form-group">
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                required
                value="{{ old('title', $page->title) }}"
            >
            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">本文</label>
            <textarea
                id="content"
                name="content"
                class="form-control"
                placeholder="ページの内容を入力..."
            >{{ old('content', $page->content) }}</textarea>
            <p class="helper-text">プレーンテキストで記述してください</p>
            @error('content')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="btn-group">
            <a href="{{ route('wiki.view', ['id' => $page->id]) }}" class="btn btn-secondary">キャンセル</a>
            <button type="submit" class="btn btn-primary">変更を保存</button>
        </div>
    </form>
</div>
@endsection
