<div id="estate__video" class="@if($videoTwo['url'] !== "") half @endif">
  @if($video)
    @if(isset($video['url']) && $video['url'] !== "")
      <div class="estate__video_left">
        <iframe src="{!! $video['url'] !!}" width="1920px" height="1080px" frameBorder="0"  allow="autoplay; fullscreen" allowFullScreen></iframe>
      </div>
    @endif
  @endif

  @if($videoTwo)
    @if(isset($videoTwo['url']) && $videoTwo['url'] !== "")
      <div class="estate__video_right">
        <iframe src="{!! $videoTwo['url'] !!}" width="1920px" height="1080px" frameBorder="0"  allow="autoplay; fullscreen" allowFullScreen></iframe>
      </div>
    @endif
  @endif
</div>
