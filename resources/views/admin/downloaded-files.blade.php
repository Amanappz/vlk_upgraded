@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-4">
          <div class="col-sm-3">
            <h1 class="m-0">Downloaded Files</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- /.content-header -->
    <section class="content">
      <input type="hidden" name="" id="district-id" value="{{$district_id}}">
      <input type="hidden" name="" id="school-id" value="{{$school_id}}">
      <input type="hidden" name="" id="year" value="{{$year}}">
      <input type="hidden" name="" id="from-date" value="{{$from_date}}">
      <input type="hidden" name="" id="to-date" value="{{$to_date}}">
      <div class="container-fluid">
        <!-- Info boxes -->
        <livewire:admin.downloaded-files-table :district-id="$district_id" :school-id="$school_id" />
      </div>
    </section>
@endsection

@push('scripts')
<script type="text/javascript">
  // DataTable replaced by Livewire component
</script>
@endpush