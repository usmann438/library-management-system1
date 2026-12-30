<div class="span3">
    <div class="sidebar">
        <ul class="widget widget-menu unstyled">
            <li>
                <a href="{{ URL::route('home') }}">
                    <span class="menu-icon icon-home" aria-hidden="true"></span>Home
                </a>
            </li>
            <li>
                <a href="{{ URL::route('students-for-approval') }}">
                    <span class="menu-icon icon-filter" aria-hidden="true"></span>Students for approval
                </a>
            </li>
            <li>
                <a href="{{ URL::route('registered-students') }}">
                    <span class="menu-icon icon-group" aria-hidden="true"></span>All Students Registered
                </a>
            </li>
            <li>
                <a href="{{ URL::route('all-books') }}">
                    <span class="menu-icon icon-th-list" aria-hidden="true"></span>All Books in Library
                </a>
            </li>
            <li>
                <a href="{{ URL::route('add-books') }}">
                    <span class="menu-icon icon-folder-open-alt" aria-hidden="true"></span>Add Books
                </a>
            </li>
            <li>
                <a href="{{ URL::route('issue-return') }}">
                    <span class="menu-icon icon-signout" aria-hidden="true"></span>Issue / Return Books
                </a>
            </li>
            <li>
                <a href="{{ URL::route('currently-issued') }}">
                    <span class="menu-icon icon-list-ul" aria-hidden="true"></span>View all books currently issued
                </a>
            </li>
        </ul>
        
        <ul class="widget widget-menu unstyled">
            <li><a href="{{ URL::route('account-sign-out') }}"><span class="menu-icon icon-wrench" aria-hidden="true"></span>Logout </a></li>
        </ul>
    </div>
</div>