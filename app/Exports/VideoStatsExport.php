<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Auth;
use App\Models\VideoStatistic;
use Illuminate\Support\Facades\Http;

class VideoStatsExport implements FromCollection, WithMapping, WithHeadings,ShouldAutoSize,WithEvents
{
	use Exportable;

	function __construct($user_id,$from_date,$to_date,$start_date,$end_date)
    {
        $this->user_id = $user_id;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
     public function collection()
     {
        if(!empty($this->from_date) && !empty($this->to_date))
        {
             $stats = VideoStatistic::where('user_id',$this->user_id)
            ->whereBetween('created_at', array($this->from_date, $this->to_date))
            ->groupBy('created_at','video_id')->get();

            $total_videos_watched = VideoStatistic::where('user_id',$this->user_id)
            ->whereBetween('created_at', array($this->from_date, $this->to_date))
            ->groupBy('video_id')->get();
            
            $watched_count = VideoStatistic::where('user_id',$this->user_id)
                            ->whereBetween('created_at', array($this->from_date, $this->to_date))
                            ->select(\DB::raw('SUM(video_statistics.watched_count) as total_views'))
                            ->groupBy('user_id')->get();
            
            if(isset($watched_count[0]))
            {
                $total_views = $watched_count[0]['total_views'];
            }
            else
            {
                $total_views = 0;
            }

            foreach ($stats->toArray() as $key => $stat)
            {
                if($key == 0)
                {   
                    $stats[$key]['total_views'] = $total_views;
                    $stats[$key]['total_videos_watched'] = count($total_videos_watched);
                }
                else
                {
                    $stats[$key]['total_views'] = "";
                    $stats[$key]['total_videos_watched'] = "";
                }
            }
            return $stats;
        }
        else
        {
            $stats = VideoStatistic::where('user_id',$this->user_id)
            ->whereBetween('created_at', array($this->start_date, $this->end_date))
            ->groupBy('created_at','video_id')->get();

            $total_videos_watched = VideoStatistic::where('user_id',$this->user_id)
            ->whereBetween('created_at', array($this->start_date, $this->end_date))
            ->groupBy('video_id')->get();
            
             $watched_count = VideoStatistic::where('user_id',$this->user_id)
                            ->select(\DB::raw('SUM(video_statistics.watched_count) as total_views'))
                            ->whereBetween('created_at', array($this->start_date, $this->end_date))
                            ->groupBy('user_id')->get();
            
            if(isset($watched_count[0]))
            {
                $total_views = $watched_count[0]['total_views'];
            }
            else
            {
                $total_views = 0;
            }
                            
            foreach ($stats->toArray() as $key => $stat)
            {
                if($key == 0)
                {
                    $stats[$key]['total_views'] = $total_views;
                    $stats[$key]['total_videos_watched'] = count($total_videos_watched);
                }
                else
                {
                    $stats[$key]['total_views'] = "";
                    $stats[$key]['total_videos_watched'] = "";
                }
            }
            return $stats;
        }
    }

    public function map($stats): array
    {
        $video_id = $stats->video_id;
        $apiKey = config('services.youtube.api_key');
        $part = 'snippet,contentDetails,statistics';
        $video_info_url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$video_id&key=$apiKey";
        $response = Http::get($video_info_url);
        $video_detail = json_decode($response);
        $video_title = $video_detail->items[0]->snippet->title;
        $data = [];
        $data[] = $video_title;
        $data[] = $stats->watched_count.' times';
        $data[] = date('d-m-Y',strtotime($stats->created_at));
        $data[] = $stats->total_views;
        $data[] = $stats->total_videos_watched;

        return $data;
    }

    public function headings(): array
    {   

        $headings = [

            'Video Title',
            'Viewed',
            'Viewed On',
            'Total Presentations',
            'Total Unique Videos Watched',
        ];
        return
        [
           $headings
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event->sheet->getStyle('A1:E1')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ]
                ]);
            },
        ];
    }
}
