<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\ChapterMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'synopsis' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);
        
        $book = new Book($request->except('cover_image'));
        $book->slug = Str::slug($request->title);
        
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $book->cover_image = $path;
        }
        
        if ($request->status === 'published') {
            $book->published_at = now();
        }
        
        $book->save();
        
        return redirect()->route('admin.books.chapters', $book)
            ->with('success', 'Buku berhasil dibuat. Sekarang tambahkan chapter.');
    }
    
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }
    
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'synopsis' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
            'title_page' => 'nullable|string',
            'welcome_message' => 'nullable|string',
            'foreword' => 'nullable|string',
            'bibliography' => 'nullable|string',
        ]);
        
        $book->fill($request->except('cover_image'));
        
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $path = $request->file('cover_image')->store('covers', 'public');
            $book->cover_image = $path;
        }
        
        if ($request->status === 'published' && $book->status !== 'published') {
            $book->published_at = now();
        }
        
        $book->save();
        
        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil diupdate.');
    }
    
    public function chapters(Book $book)
    {
        $chapters = $book->chapters()->orderBy('chapter_number')->get();
        return view('admin.books.chapters', compact('book', 'chapters'));
    }
    
    public function addChapter(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_free' => 'boolean',
        ]);
        
        $nextNumber = $book->chapters()->max('chapter_number') + 1;
        
        $chapter = $book->chapters()->create([
            'chapter_number' => $nextNumber,
            'title' => $request->title,
            'content' => $request->content,
            'is_free' => $request->boolean('is_free'),
            'order' => $nextNumber,
        ]);
        
        $book->update(['total_chapters' => $nextNumber]);
        
        return redirect()->route('admin.books.chapters', $book)
            ->with('success', 'Chapter berhasil ditambahkan.');
    }
    
    public function editChapter(Book $book, Chapter $chapter)
    {
        return view('admin.books.edit-chapter', compact('book', 'chapter'));
    }
    
    public function updateChapter(Request $request, Book $book, Chapter $chapter)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_free' => 'boolean',
        ]);
        
        $chapter->update($request->only('title', 'content', 'is_free'));
        
        return redirect()->route('admin.books.chapters', $book)
            ->with('success', 'Chapter berhasil diupdate.');
    }
    
    public function deleteChapter(Book $book, Chapter $chapter)
    {
        // Delete related media
        foreach ($chapter->media as $media) {
            if ($media->file_path) {
                Storage::disk('public')->delete($media->file_path);
            }
            $media->delete();
        }
        
        $chapter->delete();
        
        // Renumber remaining chapters
        $remainingChapters = $book->chapters()->orderBy('chapter_number')->get();
        foreach ($remainingChapters as $index => $ch) {
            $ch->update(['chapter_number' => $index + 1]);
        }
        
        $book->update(['total_chapters' => $remainingChapters->count()]);
        
        return redirect()->route('admin.books.chapters', $book)
            ->with('success', 'Chapter berhasil dihapus.');
    }
    
    public function addMedia(Request $request, Chapter $chapter)
    {
        $request->validate([
            'type' => 'required|in:image,video,audio,embed',
            'file' => 'required_if:type,image,video,audio|file|max:51200',
            'embed_url' => 'required_if:type,embed|url',
            'caption' => 'nullable|string',
            'position' => 'nullable|integer',
        ]);
        
        $data = [
            'type' => $request->type,
            'caption' => $request->caption,
            'position' => $request->position ?? ($chapter->media->count() + 1),
        ];
        
        if ($request->type === 'embed') {
            $data['embed_url'] = $request->embed_url;
        } elseif ($request->hasFile('file')) {
            $path = $request->file('file')->store('chapters/' . $chapter->id, 'public');
            $data['file_path'] = $path;
        }
        
        $chapter->media()->create($data);
        
        return back()->with('success', 'Media berhasil ditambahkan.');
    }
    
    public function deleteMedia(ChapterMedia $media)
    {
        if ($media->file_path) {
            Storage::disk('public')->delete($media->file_path);
        }
        $media->delete();
        
        return back()->with('success', 'Media berhasil dihapus.');
    }
    
    public function destroy(Book $book)
    {
        // Delete all related data
        foreach ($book->chapters as $chapter) {
            foreach ($chapter->media as $media) {
                if ($media->file_path) {
                    Storage::disk('public')->delete($media->file_path);
                }
            }
        }
        
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        
        $book->delete();
        
        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}