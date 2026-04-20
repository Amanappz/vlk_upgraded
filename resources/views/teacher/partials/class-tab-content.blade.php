@if($tab_type == 'class-quizzes-tab')
<table class="table assignments_table">
    <thead>
        <tr>
            <th scope="col">Thumbnail</th>
            <th scope="col">Link</th>
            <th scope="col">Quiz Code</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @if($content_array)
        @foreach($content_array as $key => $content)
        @php
        if(isset($content['admin_id']))
        {
          $url = asset('admin/files').'/'.$content['file'];
        }
        else
        {
            $url = asset('teacher/files').'/'.$content['file'];
        }
        @endphp
        <tr>
            <td>
                <div class="trending_video_wrapper" style="background-image: url({{$url}}); background-size: contain; background-repeat: no-repeat;background-position: center center;">
                    <a href="{{ $content['link'] }}" class="play_icon">
                    </a>
                </div>
            </td>
            <td><a href="{{ $content['link'] }}" target="_blank" style="text-decoration: none;">{{ $content['file_name'] }}</a></td>
            @php
            if($class_quiz_array[$key]['quiz_code'] != null)
            {
                $quiz_code = $class_quiz_array[$key]['quiz_code'];
            }
            else
            {
                $quiz_code = 'N/A';
            }
            @endphp
            <td>{{$quiz_code}}</td>
            <td> <span class="delete-quizz mr-3" style="font-size: 14px;color:blue;" data-id="{{$class_quiz_array[$key]['id']}}" data-type="quizz"><i class="fa fa-trash-o" style="font-size:22px;color:red;cursor: pointer;"></i></span><span class="add_quiz_code" style="font-size: 14px;color:blue;" data-id="{{$class_quiz_array[$key]['id']}}" data-toggle="modal" data-target="#add-quiz-code-modal"><i class="fa fa-plus" style="font-size:22px;color:green;cursor: pointer;"></i></span></td>
        </tr>
        @endforeach
        @else
        <div>Content Not Found.</div>
        @endif
    </tbody>
</table>
@elseif($tab_type == 'class-files-tab')
<table class="table assignments_table">
    <thead>
        <tr>
            <th scope="col">File</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @if($content_array)
        @foreach($content_array as $key => $content)
        @php
        if(isset($content['admin_id']))
        {
          $url = asset('admin/files').'/'.$content['file'];
        }
        else
        {
            $url = asset('teacher/files').'/'.$content['file'];
        }
        @endphp
        <tr>
            <td>{{ $content['file_name'] }}</td>

            <td> <span class="delete-quizz mr-3" style="font-size: 14px;color:blue;" data-id="{{$class_file_array[$key]['id']}}" data-type="file"><i class="fa fa-trash-o" style="font-size:22px;color:red;cursor: pointer;" ></i></span>
            </td>
        </tr>
        @endforeach
        @else
        <div>Content Not Found.</div>
        @endif
    </tbody>
</table>

@elseif($tab_type == 'class-members-tab')
<table class="table assignments_table">
    <thead>
        <tr>
            <th scope="col">Last Name</th>
            <th scope="col">First Name</th>
            <th scope="col">Email</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @if($content_array)
        @foreach($content_array as $key => $content)
        <tr>
            <td>{{$content['last_name']}}</td>
            <td>
            {{$content['first_name']}}
            </td>
            <td>{{$content['email']}}</td>
            <td class="col-md-12"><i class="fa fa-edit change_password mr-2" data-toggle="modal" data-target="#change-password-modal" style="font-size:20px;cursor: pointer;" data-toggle-tooltip="tooltip" data-placement="top" title="Change Password" data-id="{{$content['id']}}"></i>
            <i class="fa fa-trash-o delete_member"  style="font-size:20px;cursor: pointer;color: red;" data-toggle-tooltip="tooltip" data-placement="top" title="Remove Member" data-id="{{$content['id']}}"></i>
            </td>
        </tr>
        @endforeach
        @else
        <div>Member Not Found.</div>
        @endif
    </tbody>
</table>

@else
<table class="table assignments_table">
    <thead>
        <tr>
            <th scope="col">Assignments</th>
            <th scope="col"></th>
            @if($tab_type == 'due-assignments-tab')
            <th scope="col">Due Date</th>
            @elseif($tab_type == 'no-due-date-tab')
            <th scope="col">Start Date</th>
            @endif
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @if($video_detail_array)
        @foreach($video_detail_array as $key => $video_detail)
        @if(isset($video_detail->items[0]))
        @php
        if($content_array[$key]['id'])
        {
            $content_id =  $content_array[$key]['id'];
        }
        else
        {
            $content_id =  0;
        }
        @endphp
        <tr>
            <td>
                <div class="trending_video_wrapper" style="background-image: url({{$video_detail->items[0]->snippet->thumbnails->medium->url}}); background-size: contain; background-repeat: no-repeat;background-position: center center;width: 120px;height: 70px;">
                    <a href="{{ url('video') }}/{{ $video_detail->items[0]->id }}/{{'show'}}/{{$content_array[$key]['content_id']}}?assignment={{$content_id}}" class="play_icon">
                        <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Play.svg') }}">
                    </a>
                </div>
            </td>
            <td>{{\Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title,$limit = 30, $end = ' ...')}}</td>
            @if($tab_type == 'due-assignments-tab')
            <td>{{date('m-d-Y',strtotime($content_array[$key]['due_date']))}}</td>
            @elseif($tab_type == 'no-due-date-tab')
            <td>{{date('m-d-Y',strtotime($content_array[$key]['start_date']))}}</td>
            @endif
            <td>
                @if($tab_type == 'due-assignments-tab')
                <i class="fa fa-edit edit_due_date" data-toggle="modal" data-target="#edit-due-date-modal"  style="font-size:19px;cursor: pointer;" data-toggle-tooltip="tooltip" data-placement="top" title="Edit Due Date" data-id="{{$content_id}}" onclick="setDueDate()"></i>
                @endif
                <span class="delete-assignment" style="font-size: 14px;color:blue;" data-id="{{$content_id}}"><i class="fa fa-trash-o mr-1" style="font-size:22px;color:red"></i>
                </span>
            </td>
        </tr>
        @endif
        @endforeach
        @else
        <div>Content Not Found.</div>
        @endif
    </tbody>
</table>
@endif