@extends('layouts.app')

@section('content')

<section class="section">
    <div class="admin-container fade-up">
        
        <div class="admin-header">
            <h2>Admin_Panel</h2>
            <div>
                <a href="{{ route('portfolio.index') }}" class="btn btn-outline btn-sm">← Back to Portfolio</a>
                <a href="{{ route('admin.create') }}" class="btn btn-sm" style="margin-left: 10px;">+ Add Project</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                > {{ session('success') }}
            </div>
        @endif

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="30%">Title</th>
                        <th width="35%">Tech Stack</th>
                        <th width="30%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>{{ $project->id }}</td>
                            <td><strong>{{ $project->title }}</strong></td>
                            <td>
                                <div class="tech-stack" style="margin:0;">
                                    @foreach(array_slice(explode(',', $project->tech_stack), 0, 3) as $tech)
                                        <span class="tech-tag" style="padding: 2px 6px; font-size: 0.7rem;">{{ trim($tech) }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.edit', $project->id) }}" class="btn btn-sm">Edit</a>
                                    
                                    <form action="{{ route('admin.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Hapus project ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Del</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem;">No projects found in database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</section>

@endsection
