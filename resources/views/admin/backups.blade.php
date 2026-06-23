@extends('layouts.admin')

@section('title', 'Database Backups – Jenny Beauty & Jewelry')
@section('page_title', 'Database Backups')

@section('content')

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">Manage local database snapshots (SQL dumps)</span>
        <a href="{{ route('admin.backups.create') }}" class="btn btn-premium-pink">
            <i class="bi bi-cloud-arrow-up-fill"></i> Create Backup
        </a>
    </div>

    
    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
        @if(empty($backups))
            <div class="text-center py-5">
                <i class="bi bi-database-exclamation fs-1 text-muted"></i>
                <h5 class="mt-3">No Backups Found</h5>
                <p class="text-muted small">Click 'Create Backup' to generate your first database snapshot.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-muted small">
                            <th scope="col" style="border-bottom-width: 1px;">Snapshot Filename</th>
                            <th scope="col" style="border-bottom-width: 1px;">File Size</th>
                            <th scope="col" style="border-bottom-width: 1px;">Created At</th>
                            <th scope="col" style="border-bottom-width: 1px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($backups as $backup)
                            <tr>
                                <td class="py-3 fw-bold small text-primary"><i class="bi bi-filetype-sql me-1"></i> {{ $backup['filename'] }}</td>
                                <td class="py-3 text-muted small">{{ $backup['size'] }}</td>
                                <td class="py-3 text-muted small">{{ $backup['created_at'] }}</td>
                                <td class="py-3 text-end">
                                    
                                    <a href="{{ route('admin.backups.download', $backup['filename']) }}" 
                                       class="btn btn-sm btn-light border me-1" 
                                       title="Download SQL File">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    
                                    
                                    <a href="{{ route('admin.backups.restore', $backup['filename']) }}" 
                                       class="btn btn-sm btn-light border text-warning me-1" 
                                       onclick="return confirm('WARNING: Restoring the database will overwrite all current tables, orders, products, and user accounts. Do you wish to proceed?')"
                                       title="Restore Snapshot">
                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                    </a>
                                    
                                    
                                    <a href="{{ route('admin.backups.delete', $backup['filename']) }}" 
                                       class="btn btn-sm btn-light border text-danger" 
                                       onclick="return confirm('Are you sure you want to delete this backup file?')"
                                       title="Delete Snapshot">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
