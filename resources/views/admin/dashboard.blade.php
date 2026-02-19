@extends('layouts.admin')

@section('content')
<style>
    .folder-container {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 10px;
        border-radius: 5px;
        transition: background-color 0.2s;
        overflow: visible;
    }

    .folder-container:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .folder-icon {
        font-size: 2.5rem;
        display: block;
        color: #ffd04c;
    }


    .folder-name {
        margin-top: 0.5rem;
        font-size: 0.9rem;
        word-break: break-word;
        text-align: center;
        color: #333;
    }

    .drive-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .file-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 10px;
        border-radius: 5px;
        transition: background-color 0.2s;
        overflow: visible;
    }


    .file-item:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .file-icon {
        font-size: 2rem;
        margin-bottom: 5px;
    }

    .file-details {
        width: 100%;
        font-size: 0.8rem;
        color: #666;
        text-align: center;
    }

    /* Context Menu Styles */
    .context-menu {
        display: none;
        position: absolute;
        z-index: 1000;
        background-color: white;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        min-width: 150px;
    }

    .context-menu-item {
        padding: 8px 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .context-menu-item:hover {
        background-color: #f5f5f5;
    }

    .context-menu-item i {
        margin-right: 8px;
    }
</style>
<div class="card">
    <div class="card-header">{{ __('File Manager') }}</div>

    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                @foreach($breadcrumbs as $breadcrumb)
                    @if($loop->last)
                        <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard.path', ['path' => $breadcrumb['path']]) }}">
                                {{ $breadcrumb['name'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>

        <!-- Admin Actions -->
        @if($isAdmin)
        <div class="mb-4">
            <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                <i class="bi bi-upload"></i> Upload File
            </button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                <i class="bi bi-folder-plus"></i> Create Folder
            </button>
        </div>

        <!-- Upload File Modal -->
        <div class="modal fade" id="uploadFileModal" tabindex="-1" aria-labelledby="uploadFileModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadFileModalLabel">Upload File</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.upload.file') }}" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            @csrf
                            <input type="hidden" name="current_path" value="{{ $currentPath }}">
                            <div class="mb-3">
                                <label for="file" class="form-label">Select File</label>
                                <input type="file" class="form-control" id="file" name="file" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Create Folder Modal -->
        <div class="modal fade" id="createFolderModal" tabindex="-1" aria-labelledby="createFolderModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createFolderModalLabel">Create Folder</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.create.folder') }}" method="POST">
                        <div class="modal-body">
                            @csrf
                            <input type="hidden" name="current_path" value="{{ $currentPath }}">
                            <div class="mb-3">
                                <label for="folder_name" class="form-label">Folder Name</label>
                                <input type="text" class="form-control" id="folder_name" name="folder_name" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @endif

        <!-- Directories -->
        @if(count($directories) > 0)
        <h4 class="mt-4">Folders</h4>
        <div class="drive-grid">
            @foreach($directories as $directory)
            <div class="folder-container" data-path="{{ $directory['path'] }}" data-type="directory" data-name="{{ $directory['name'] }}">
                <a href="{{ route('admin.dashboard.path', ['path' => $directory['path']]) }}" class="text-decoration-none text-center">
                    <i class="bi bi-folder-fill folder-icon"></i>
                    <div class="folder-name">{{ $directory['name'] }}</div>
                </a>
                @if($isAdmin)
                    <div class="context-menu" id="context-menu-folder-{{ $loop->index }}">
                        <div class="context-menu-item rename-item" data-bs-toggle="modal" data-bs-target="#renameModal" data-path="{{ $directory['path'] }}" data-type="directory" data-name="{{ $directory['name'] }}">
                            <i class="bi bi-pencil"></i> Rename
                        </div>
                        <div class="context-menu-item delete-item" data-bs-toggle="modal" data-bs-target="#deleteModal" data-path="{{ $directory['path'] }}" data-type="directory" data-name="{{ $directory['name'] }}">
                            <i class="bi bi-trash"></i> Delete
                        </div>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Files -->
        @if(count($files) > 0)
        <h4 class="mt-4">Files</h4>
        <div class="drive-grid">
            @foreach($files as $file)
            <div class="file-item" data-path="{{ $file['path'] }}" data-type="file" data-name="{{ $file['name'] }}">
                <a href="{{ $file['url'] }}" target="_blank" class="text-decoration-none text-center">
                    <i class="bi bi-file-earmark text-primary file-icon"></i>
                    <div class="folder-name">{{ $file['name'] }}</div>
                </a>
                <div class="file-details">
                    {{ round($file['size'] / 1024, 2) }} KB
                </div>
                @if($isAdmin)
                    <div class="context-menu" id="context-menu-file-{{ $loop->index }}">
                        <div class="context-menu-item rename-item" data-bs-toggle="modal" data-bs-target="#renameModal" data-path="{{ $file['path'] }}" data-type="file" data-name="{{ $file['name'] }}">
                            <i class="bi bi-pencil"></i> Rename
                        </div>
                        <div class="context-menu-item delete-item" data-bs-toggle="modal" data-bs-target="#deleteModal" data-path="{{ $file['path'] }}" data-type="file" data-name="{{ $file['name'] }}">
                            <i class="bi bi-trash"></i> Delete
                        </div>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        @if(count($directories) === 0 && count($files) === 0)
        <div class="alert alert-info mt-4">
            This folder is empty.
        </div>
        @endif

        @if($isAdmin)
        <!-- Rename Modal -->
        <div class="modal fade" id="renameModal" tabindex="-1" aria-labelledby="renameModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="renameModalLabel">Rename</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.rename') }}" method="POST">
                        <div class="modal-body">
                            @csrf
                            <input type="hidden" name="path" id="rename-path">
                            <input type="hidden" name="type" id="rename-type">
                            <input type="hidden" name="current_path" value="{{ $currentPath }}">
                            <div class="mb-3">
                                <label for="new_name" class="form-label">New Name</label>
                                <input type="text" class="form-control" id="new_name" name="new_name" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Rename</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.delete') }}" method="POST">
                        <div class="modal-body">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="path" id="delete-path">
                            <input type="hidden" name="type" id="delete-type">
                            <p>Are you sure you want to delete <span id="delete-name"></span>?</p>
                            <p class="text-danger">This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all folder and file containers
        const folderContainers = document.querySelectorAll('.folder-container');
        const fileItems = document.querySelectorAll('.file-item');

        // Function to handle right-click on folders and files
        function handleRightClick(event, element) {
            event.preventDefault();

            // Hide all context menus first
            document.querySelectorAll('.context-menu').forEach(menu => {
                menu.style.display = 'none';
            });

            // Show the context menu for this element
            const contextMenu = element.querySelector('.context-menu');
            if (contextMenu) {
                contextMenu.style.display = 'block';

                // Position the context menu at the mouse position
                contextMenu.style.left = (event.clientX - element.getBoundingClientRect().left) + 'px';
                contextMenu.style.top = (event.clientY - element.getBoundingClientRect().top) + 'px';
            }
        }

        // Add right-click event listeners to folders
        folderContainers.forEach(folder => {
            folder.addEventListener('contextmenu', (event) => {
                handleRightClick(event, folder);
            });
        });

        // Add right-click event listeners to files
        fileItems.forEach(file => {
            file.addEventListener('contextmenu', (event) => {
                handleRightClick(event, file);
            });
        });

        // Hide context menu when clicking elsewhere
        document.addEventListener('click', () => {
            document.querySelectorAll('.context-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        });

        // Set up rename modal
        const renameItems = document.querySelectorAll('.rename-item');
        renameItems.forEach(item => {
            item.addEventListener('click', () => {
                const path = item.getAttribute('data-path');
                const type = item.getAttribute('data-type');
                const name = item.getAttribute('data-name');

                document.getElementById('rename-path').value = path;
                document.getElementById('rename-type').value = type;
                document.getElementById('new_name').value = name;
            });
        });

        // Set up delete modal
        const deleteItems = document.querySelectorAll('.delete-item');
        deleteItems.forEach(item => {
            item.addEventListener('click', () => {
                const path = item.getAttribute('data-path');
                const type = item.getAttribute('data-type');
                const name = item.getAttribute('data-name');

                document.getElementById('delete-path').value = path;
                document.getElementById('delete-type').value = type;
                document.getElementById('delete-name').textContent = name;
            });
        });
    });
</script>

@endsection
