@extends('layouts.app')

@section('content')
<div class="form-card">
    <h2>ページ情報を入力</h2>
    <form method="post" action="{{ route('wiki.store') }}">
        @csrf
        <div class="form-group">
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                required
                placeholder="ページのタイトルを入力..."
                autofocus
                value="{{ old('title') }}"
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
            >{{ old('content') }}</textarea>
            <p class="helper-text">プレーンテキストで記述してください</p>
            @error('content')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="btn-group">
            <a href="{{ route('wiki.index') }}" class="btn btn-secondary">キャンセル</a>
            <button type="submit" class="btn btn-primary">ページを作成</button>
        </div>
    </form>
</div>
@endsection
