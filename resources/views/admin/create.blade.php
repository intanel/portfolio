@extends('layouts.app')

@section('content')

<section class="section">
    <div class="admin-container fade-up">
        
        <div class="admin-header">
            <h2>Add_New_Project</h2>
            <a href="{{ route('admin.index') }}" class="btn btn-outline btn-sm">← Cancel</a>
        </div>

        <div class="admin-form">
            <form action="{{ route('admin.store') }}" method="POST">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="title">> Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
                        @error('title') <span class="text-danger" style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="tech_stack">> Tech Stack (comma separated) *</label>
                        <input type="text" id="tech_stack" name="tech_stack" value="{{ old('tech_stack') }}" placeholder="Laravel, Vue, MySQL" required>
                        @error('tech_stack') <span class="text-danger" style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">> Description *</label>
                    <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                    @error('description') <span class="text-danger" style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="image">> Image URL (optional)</label>
                    <input type="url" id="image" name="image" value="{{ old('image') }}" placeholder="https://...">
                    @error('image') <span class="text-danger" style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="live_url">> Live Demo URL (optional)</label>
                        <input type="url" id="live_url" name="live_url" value="{{ old('live_url') }}" placeholder="https://...">
                        @error('live_url') <span class="text-danger" style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="github_url">> GitHub URL (optional)</label>
                        <input type="url" id="github_url" name="github_url" value="{{ old('github_url') }}" placeholder="https://github.com/...">
                        @error('github_url') <span class="text-danger" style="color:#ef4444; font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <button type="submit" class="btn">_Save Project</button>
            </form>
        </div>

    </div>
</section>

@endsection
