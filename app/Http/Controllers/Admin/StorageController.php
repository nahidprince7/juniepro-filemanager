<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class StorageController extends Controller
{
    /**
     * Ensure the required symbolic links exist.
     *
     * @return void
     */
    private function ensureSymbolicLinksExist()
    {
        $publicPath = public_path('file-manager');
        $targetPath = storage_path('app/public/file-manager');

        // Create the target directory if it doesn't exist
        if (!File::exists($targetPath)) {
            File::makeDirectory($targetPath, 0755, true);
        }

        // Create the symbolic link if it doesn't exist
        if (!File::exists($publicPath)) {
            File::link($targetPath, $publicPath);
        }
    }

    /**
     * Display the storage folders and files.
     *
     * @param Request $request
     * @param string|null $path
     * @return \Illuminate\View\View
     */
    public function index(Request $request, $path = null)
    {
        // Ensure symbolic links exist
        $this->ensureSymbolicLinksExist();
        // Set empty string as the root directory
        $basePath = '';
        $currentPath = $path ?: $basePath;
        $breadcrumbs = $this->generateBreadcrumbs($currentPath);

        // Get all directories and files in the current path
        $directories = Storage::disk('main')->directories($currentPath);
        $files = Storage::disk('main')->files($currentPath);

        // Format directories for display
        $formattedDirectories = [];
        foreach ($directories as $directory) {
            $formattedDirectories[] = [
                'name' => basename($directory),
                'path' => $directory,
                'type' => 'directory'
            ];
        }

        // Format files for display
        $formattedFiles = [];
        foreach ($files as $file) {
            $fileName = basename($file);
            // Skip files that start with '.'
            if (substr($fileName, 0, 1) === '.') {
                continue;
            }

            $formattedFiles[] = [
                'name' => $fileName,
                'path' => $file,
                'size' => Storage::disk('main')->size($file),
                'last_modified' => Storage::disk('main')->lastModified($file),
                'type' => 'file',
                'url' => Storage::disk('main')->url($file)
            ];
        }

        return view('admin.dashboard', [
            'currentPath' => $currentPath,
            'breadcrumbs' => $breadcrumbs,
            'directories' => $formattedDirectories,
            'files' => $formattedFiles,
            'isAdmin' => Auth::user()->isAdmin()
        ]);
    }

    /**
     * Upload a file to the storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadFile(Request $request)
    {
        // Ensure symbolic links exist
        $this->ensureSymbolicLinksExist();
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to upload files.');
        }

        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'current_path' => 'nullable|string'
        ]);

        $path = $request->input('current_path', '');

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $path ? $path . '/' . $fileName : $fileName;

        // Check if file already exists
        if (Storage::disk('main')->exists($filePath)) {
            return redirect()->back()->with('error', 'A file with this name already exists. Please use the rename option or choose a different name.');
        }

        // Store the file in the main disk
        $file->storeAs($path, $fileName, 'main');

        return redirect()->back()->with('status', 'File uploaded successfully.');
    }

    /**
     * Create a new folder in the storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createFolder(Request $request)
    {
        // Ensure symbolic links exist
        $this->ensureSymbolicLinksExist();
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to create folders.');
        }

        $request->validate([
            'folder_name' => 'required|string|max:255',
            'current_path' => 'nullable|string'
        ]);

        $folderName = Str::slug($request->input('folder_name'), '-');
        $path = $request->input('current_path', '');
        $newFolderPath = $path ? $path . '/' . $folderName : $folderName;

        // Check if folder already exists
        if (Storage::disk('main')->exists($newFolderPath)) {
            return redirect()->back()->with('error', 'A folder with this name already exists. Please use the rename option or choose a different name.');
        }

        // Create the directory
        Storage::disk('main')->makeDirectory($newFolderPath);

        return redirect()->back()->with('status', 'Folder created successfully.');
    }

    /**
     * Delete a file or folder from storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(Request $request)
    {
        // Ensure symbolic links exist
        $this->ensureSymbolicLinksExist();
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to delete files or folders.');
        }

        $request->validate([
            'path' => 'required|string',
            'type' => 'required|in:file,directory'
        ]);

        $path = $request->input('path');
        $type = $request->input('type');

        if ($type === 'file') {
            Storage::disk('main')->delete($path);
            $message = 'File deleted successfully.';
        } else {
            // Prevent deletion of the root directory
            if ($path === '') {
                return redirect()->back()->with('error', 'Cannot delete the root directory.');
            }
            Storage::disk('main')->deleteDirectory($path);
            $message = 'Folder deleted successfully.';
        }

        return redirect()->back()->with('status', $message);
    }

    /**
     * Generate breadcrumbs for navigation.
     *
     * @param string $path
     * @return array
     */
    private function generateBreadcrumbs($path)
    {
        $basePath = '';
        $breadcrumbs = [
            [
                'name' => 'Home',
                'path' => $basePath
            ]
        ];

        if ($path === $basePath) {
            return $breadcrumbs;
        }

        $segments = explode('/', $path);
        $currentPath = '';

        foreach ($segments as $segment) {
            $currentPath .= ($currentPath ? '/' : '') . $segment;
            $breadcrumbs[] = [
                'name' => $segment,
                'path' => $currentPath
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Rename a file or folder in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function rename(Request $request)
    {
        // Ensure symbolic links exist
        $this->ensureSymbolicLinksExist();
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'You do not have permission to rename files or folders.');
        }

        $request->validate([
            'path' => 'required|string',
            'type' => 'required|in:file,directory',
            'new_name' => 'required|string|max:255',
            'current_path' => 'nullable|string'
        ]);

        $path = $request->input('path');
        $type = $request->input('type');
        $newName = $type === 'file' ? $request->input('new_name') : Str::slug($request->input('new_name'), '-');
        $currentPath = $request->input('current_path', '');

        // Get the directory path and the old name
        $pathInfo = pathinfo($path);
        $directory = $pathInfo['dirname'] === '.' ? '' : $pathInfo['dirname'];
        $oldName = $pathInfo['basename'];

        // Construct the new path
        $newPath = $directory ? $directory . '/' . $newName : $newName;

        // Check if the new path already exists
        if (Storage::disk('main')->exists($newPath)) {
            return redirect()->back()->with('error', 'A file or folder with this name already exists. Please choose a different name.');
        }

        // Rename the file or folder
        if ($type === 'file') {
            // For files, we need to copy and then delete
            $content = Storage::disk('main')->get($path);
            Storage::disk('main')->put($newPath, $content);
            Storage::disk('main')->delete($path);
            $message = 'File renamed successfully.';
        } else {
            // For directories, we need to move all contents
            $files = Storage::disk('main')->allFiles($path);
            $directories = Storage::disk('main')->allDirectories($path);

            // Create the new directory
            Storage::disk('main')->makeDirectory($newPath);

            // Move all files
            foreach ($files as $file) {
                $relativePath = substr($file, strlen($path));
                $content = Storage::disk('main')->get($file);
                Storage::disk('main')->put($newPath . $relativePath, $content);
            }

            // Move all directories
            foreach ($directories as $directory) {
                $relativePath = substr($directory, strlen($path));
                Storage::disk('main')->makeDirectory($newPath . $relativePath);

                // Move files in subdirectories
                $subFiles = Storage::disk('main')->files($directory);
                foreach ($subFiles as $subFile) {
                    $subRelativePath = substr($subFile, strlen($path));
                    $content = Storage::disk('main')->get($subFile);
                    Storage::disk('main')->put($newPath . $subRelativePath, $content);
                }
            }

            // Delete the old directory
            Storage::disk('main')->deleteDirectory($path);
            $message = 'Folder renamed successfully.';
        }

        return redirect()->back()->with('status', $message);
    }
}
