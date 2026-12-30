@extends('layout.index')

@section('content')
<div class="content">
    <div class="btn-controls">
        <div class="btn-box-row row-fluid">
            <button class="btn-box span12">
                <strong>Automated Library Management System</strong>
            </button>
        </div>

        <div class="btn-box-row row-fluid">
            <button class="btn-box big span4 homepage-form-box" id="findbookbox">
                <span class="icon-list" aria-hidden="true"></span>
                <strong>Find Book</strong>
            </button>

            <button class="btn-box big span4 homepage-form-box" id="findissuebox">
                <span class="icon-book" aria-hidden="true"></span>
                <strong>Find Book Issue</strong>
            </button>

            <button class="btn-box big span4 homepage-form-box" id="findstudentbox">
                <span class="icon-user" aria-hidden="true"></span>
                <strong>Find Student</strong>
            </button>
        </div>

        <div class="content">
            <div class="module" style="display: none;">
                <div class="module-body">
                    <form class="form-horizontal row-fluid" id="findbookform">
                        <div class="control-group">
                            <label class="control-label" for="panel-index-field-1">Name or author<br>of the book</label>
                            <div class="controls">
                                <div class="span9">
                                    <textarea id="panel-index-field-1" class="span12" rows="2"></textarea>
                                </div>
                                <div class="span3">
                                    <button type="button" class="btn homepage-form-submit">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <table class="table table-striped table-bordered table-condensed" style="display: none;">
                        <thead>
                            <tr>
                                <th>Book ID</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="book-results"></tbody>
                    </table>
                </div>
            </div>
            
            <div class="module" style="display: none;">
                <div class="module-body">
                    <form class="form-horizontal row-fluid" id="findissueform">
                        <div class="control-group">
                            <label class="control-label" for="panel-index-field-2">Enter Book ID</label>
                            <div class="controls">
                                <input id="panel-index-field-2" type="number" placeholder="" class="span9">
                                <button type="button" class="btn homepage-form-submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="module-body module-body-results"></div>
            </div>

            <div class="module" style="display: none;">
                <div class="module-body">
                    <form class="form-horizontal row-fluid" id="findstudentform">
                        <div class="control-group">
                            <label class="control-label" for="panel-index-field-3">Enter Student ID</label>
                            <div class="controls">
                                <input id="panel-index-field-3" type="text" placeholder="" class="span9">
                                <button type="button" class="btn homepage-form-submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="module-body module-body-results"></div>
            </div>
        </div>
    </div>
</div>
@stop


@section('custom_bottom_script')
<script type="text/javascript">
    var branches_list = {{ json_encode($branch_list) }},
        student_categories_list = {{ json_encode($student_categories_list) }};
    var categories_list = {{ json_encode($categories_list) }}
</script>

<script type="text/javascript" src="{{ Config::get('view.custom.js') }}/script.mainpage.js"></script>


<script type="text/template" id="search_book">
    @include('underscore.search_book')
</script>
<script type="text/template" id="search_issue">
    @include('underscore.search_issue')
</script>
<script type="text/template" id="search_student">
    @include('underscore.search_student')
</script>
<script type="text/template" id="approvalstudents_show">
    @include('underscore.approvalstudents_show')
</script>
@stop
