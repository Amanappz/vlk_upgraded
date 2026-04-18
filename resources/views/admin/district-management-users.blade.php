@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          
          <div class="col-sm-4 col-md-1 mb-2">
            <h2>Users</h2>
            </div>
             <div class="col-sm-4 col-md-3 mb-2 mr-1 refresh_div" style="display: none;">
                <button type="button" class="btn " id="refresh-btn"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Reset District
            </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <!-- <li class="breadcrumb-item active">Dashboard v2</li> -->
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row no-gutters">
          <div class="form-group col- mr-2">
            <select id='school' class="form-control" style="width: 200px" disabled="true">
              <option value="{{$school->referral_code}}" data-school-id="{{$school->id}}">{{$school->name}}</option>
            </select>
          </div>
          <div class="form-group col- mr-3" id="district-school-div">
            <select id='district-school' class="form-control" style="width: 200px">
              <option value="0" disabled selected>Select School</option>
              @foreach($district_schools as $district_school)
              <option value="{{ $district_school['id']}}" data-district-id="{{ $district_school['district_id']}}">{{ $district_school['name']}}</option>
              @endforeach
            </select>
          </div>
          <div class="col- ml-auto">
                <div class="row no-gutters input-daterange">
                 <div class="col- mr-3">
                    <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" readonly />
                </div>
                <div class="col- mr-3">
                    <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" readonly />
                </div>
                  <div class="col-">
                    <button type="button" name="filter" id="filter" class="btn btn-primary">Filter</button>
                    <button type="button" name="refresh" id="refresh" class="btn btn-warning">Reset</button>
                    <button type="button" name="export" id="export" class="btn btn-success">Export</button>
                </div>
            </div>
          </div>
        </div>
        <div class="row ">
          <div class="col-md-4 mt-2">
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
        <div class="row ">
          <div class="col-md-4 mt-2">
             <select id='status' class="form-control" style="width: 288px;">
              <option value="" disabled>Status</option>
              <option selected value="active" >Active</option>
              <option value="inactive" >Inactive</option>
          </select>
          </div>
        </div>
        <br>
        <!-- Info boxes -->
        <div class="row position-relative" >
             <div class="col-md-12 text-right">
                <label ><span id="zero-label">TOTAL DISTRICT TEACHER LIVE VIDEOS:</span> <span id="total_live_views_teacher"></span></label>
              </div>

           <!--   <div class="col-md-12 text-right">
                <label ><span id="fifth-label">TOTAL DISTRICT TEACHER UNIQUE LIVE VIDEOS:</span> <span id="total_live_unique_views_teacher"></span></label>
              </div>

               <div class="col-md-12 text-right">
                <label ><span id="six-label">TOTAL DISTRICT STUDENT LIVE VIDEOS VIEWS:</span> <span id="total_student_live_video_views"></span></label>
              </div> -->

            <div class="col-md-12 text-right">
                <label><span id="first-label">TOTAL DISTRICT TEACHER PRESENTATIONS:</span> <span id="total_views">0</span></label>
            </div>
              <div class="col-md-12 text-right">
                <label ><span id="second-label">DISTRICT UNIQUE VIDEOS USED:</span> <span id="videos_watched_count"></span></label>
              </div>
              <div class="col-md-12 text-right">
                <label ><span id="third-label">TOTAL DISTRICT STUDENT VIEWS:</span> <span id="total_student_views"></span></label>
              </div>
               <div class="col-md-12 text-right">
                <label ><span id="fourth-label"> TOTAL DOWNLOADED FILES:</span> <span id="total_download_files"></span></label>
              </div>
        </div>
        <livewire:admin.district-management-users-table />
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