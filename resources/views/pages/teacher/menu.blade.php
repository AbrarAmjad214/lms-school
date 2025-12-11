{{-- Teacher-specific menu items --}}

@if(Qs::userIsTeacher())
    {{-- Question Papers --}}
    <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['papers.index', 'papers.create', 'papers.edit', 'papers.view']) ? 'nav-item-expanded nav-item-open' : '' }}">
        <a href="#" class="nav-link {{ in_array(Route::currentRouteName(), ['papers.index', 'papers.create', 'papers.edit', 'papers.view']) ? 'active' : '' }}">
            <i class="icon-file-text"></i>
            <span>Question Papers</span>
        </a>

        <ul class="nav nav-group-sub" data-submenu-title="Question Papers">
            <li class="nav-item">
                <a href="{{ route('papers.index') }}" class="nav-link {{ Route::is('papers.index') ? 'active' : '' }}">
                    <i class="icon-list"></i> All Papers
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('papers.create') }}" class="nav-link {{ Route::is('papers.create') ? 'active' : '' }}">
                    <i class="icon-plus"></i> Create Paper
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('chapters.import_questions_form') }}" class="nav-link {{ Route::is('chapters.import_questions_form') ? 'active' : '' }}">
                    <i class="icon-upload"></i> Import Questions
                </a>
            </li>
        </ul>
    </li>

    {{-- Books --}}
    <li class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['books.index', 'books.create', 'books.edit', 'books.show']) ? 'nav-item-expanded nav-item-open' : '' }}">
        <a href="#" class="nav-link {{ in_array(Route::currentRouteName(), ['books.index', 'books.create', 'books.edit', 'books.show']) ? 'active' : '' }}">
            <i class="icon-books"></i>
            <span>Books</span>
        </a>

        <ul class="nav nav-group-sub" data-submenu-title="Books">
            <li class="nav-item">
                <a href="{{ route('books.index') }}" class="nav-link {{ Route::is('books.index') ? 'active' : '' }}">
                    <i class="icon-list"></i> All Books
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('books.create') }}" class="nav-link {{ Route::is('books.create') ? 'active' : '' }}">
                    <i class="icon-plus"></i> Add Book
                </a>
            </li>
        </ul>
    </li>
@endif

