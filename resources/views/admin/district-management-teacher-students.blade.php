@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">{{$teacher_name}}</h1>
          </div>
         <!--  <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active" id="back" style="cursor: pointer;"> << Back</li>
            </ol>
          </div> -->
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
         <div class="row  mb-4">
          <div class="col-md-1">
              <button type="button" name="export" id="export" class="btn btn-success">Export</button>
          </div>
          <div class="col-md-2">
                <select id='year' class="form-control" style="width: 288px;">
                <option value="" disabled>School Year</option>
                  @if($school_year_periods)
                  @php
                  $current_year = date('Y');
                  @endphp
                  @foreach($school_year_periods as $key2 => $school_year_period)
                  @if($school_year_period['year'] == $current_year)
                  <option selected value="{{$school_year_period['year']}}" >{{$school_year_period['school_year_period']}}</option>
                  @else
                   <option  value="{{$school_year_period['year']}}" >{{$school_year_period['school_year_period']}}</option>
                  @endif
                  @endforeach
                  @endif
                </select>
              </div>
        </div>
        <!-- Info boxes -->
        <div class="position-relative">
        <div class="row">
             <div class="col-md-12 text-right">
                <label>TOTAL STUDENT VIEWS: <span id="total_views">0</span></label>
              </div>
              <div class="col-md-12 text-right">
                <label>TEACHER UNIQUE VIDEOS USED: <span id="videos_watched_count"></span></label>
              </div>
        </div>
        <livewire:admin.teacher-students-table :teacher-id="$teacher_id" />
    </div>
        <!-- /.row -->
      </div>
    </section>
    <!-- /.content -->
@endsection

@push('scripts')
<script type="text/javascript">
  // DataTable replaced by Livewire component
</script>
@endpush