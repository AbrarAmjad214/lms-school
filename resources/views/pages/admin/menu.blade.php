{{-- Admin-specific menu items --}}

{{-- Question Papers (View Only) --}}
<li class="nav-item">
    <a href="{{ route('papers.index') }}" class="nav-link {{ Route::is('papers.index') ? 'active' : '' }}">
        <i class="icon-file-text"></i>
        <span>Question Papers</span>
    </a>
</li>

{{-- Import Questions --}}
<li class="nav-item">
    <a href="{{ route('chapters.import_questions_form') }}" class="nav-link {{ Route::is('chapters.import_questions_form') ? 'active' : '' }}">
        <i class="icon-upload"></i>
        <span>Import Questions</span>
    </a>
</li>

{{-- Books Management --}}
<li class="nav-item">
    <a href="{{ route('books.index') }}" class="nav-link {{ in_array(Route::currentRouteName(), ['books.index', 'books.create', 'books.edit', 'books.show']) ? 'active' : '' }}">
        <i class="icon-books"></i>
        <span>Books</span>
    </a>
</li>

