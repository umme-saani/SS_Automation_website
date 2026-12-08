@if(!empty($milestones))
@php
    $class_index = $milestone_index = 1;
    $milestone_list = $milestone_details = '';
    foreach ($milestones as $milestone) {
        $arrow_class = 'longArrowUp';
        switch ($class_index) {
            case 1:
                $arrow_class = 'longArrowUp';
                $circle_class = 'darkBlue';
                break;
            case 2:
                $arrow_class = 'shortArrowDown';
                $circle_class = 'darkBlue';
                break;
            case 3:
                $arrow_class = 'shortArrowUp';
                $circle_class = 'lightBlue';
                break;
            case 4:
                $arrow_class = 'longArrowDown';
                $circle_class = 'lightBlue';
                $class_index = 0;
                break;
            default:
                $class_index = 0;
                break;
        }
        $milestone_list .= '<li class="smallCircle-wrap '.$arrow_class.'">
            <div class="small-Circle '.$circle_class.'" href="#fancybox'.$milestone_index.'" data-fancybox="milestones" rel="group">'.$milestone->title.'<span>'.$milestone->year.'</span>
            </div>
        </li>';

        $milestone_details .= '<div class="modal-team modal milestones-wrapper heightWrapper" id="fancybox'.$milestone_index.'" style="display:none;">
        <div class="modal-dailog container p0">
            <div class="modal-content milestonesPopup">
                <h2>'.$milestone->year.'</h2>
                <h3>'.$milestone->title.'</h3>
                <p>'.$milestone->description.'</p>
            </div>
            </div>
        </div>';

        $class_index++;
        $milestone_index++;
    }
@endphp
<section class="timeline">
    <ol>
      {!! $milestone_list !!}
      <li></li>
    </ol>
</section>
{!! $milestone_details !!}
@endif