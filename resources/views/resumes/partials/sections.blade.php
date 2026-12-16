@foreach($sections as $sec)
  @if($sec === 'summary' && $summaryText)
    <div class="sec">
      <div class="sec-title">Professional Summary</div>
      <p class="summary-text">{{ $summaryText }}</p>
    </div>
  @elseif($sec === 'experience' && $user->experiences->isNotEmpty())
    <div class="sec">
      <div class="sec-title">Work Experience</div>
      @foreach($user->experiences as $exp)
        <div class="item">
          <div class="item-head">
            <span class="item-title">{{ $exp->role }} — {{ $exp->company }}</span>
            <span class="item-date">{{ $exp->start_date }} – {{ $exp->is_current ? 'Present' : $exp->end_date }}</span>
          </div>
          @if($exp->location)<div class="item-sub">{{ $exp->location }}</div>@endif
          @if(count($exp->descriptionLines()) > 0)
            <ul class="bullets">
              @foreach($exp->descriptionLines() as $line)
                <li>{{ $line }}</li>
              @endforeach
            </ul>
          @endif
          @if($exp->skills_used)<div class="item-meta"><strong>Tech:</strong> {{ $exp->skills_used }}</div>@endif
        </div>
      @endforeach
    </div>
  @elseif($sec === 'education' && $user->educations->isNotEmpty())
    <div class="sec">
      <div class="sec-title">Education</div>
      @foreach($user->educations as $edu)
        <div class="item">
          <div class="item-head">
            <span class="item-title">{{ $edu->degree }}</span>
            <span class="item-date">{{ $edu->start_year }}@if($edu->end_year) – {{ $edu->end_year }}@endif</span>
          </div>
          <div class="item-sub">{{ $edu->institution }}@if($edu->grade) &bull; Grade: {{ $edu->grade }}@endif</div>
          @if($edu->description)<p class="item-desc">{{ $edu->description }}</p>@endif
        </div>
      @endforeach
    </div>
  @elseif($sec === 'skills' && $user->skills->isNotEmpty())
    <div class="sec">
      <div class="sec-title">Skills</div>
      <div class="skills-wrap">
        @foreach($user->skills as $skill)
          <span class="skill-pill">{{ $skill->name }} ({{ $skill->percentage }}%)</span>
        @endforeach
      </div>
    </div>
  @elseif($sec === 'projects' && $user->projects->isNotEmpty())
    <div class="sec">
      <div class="sec-title">Projects</div>
      @foreach($user->projects as $project)
        <div class="item">
          <div class="item-head">
            <span class="item-title">{{ $project->title }}</span>
            @if($project->technologies)<span class="item-date">{{ $project->technologies }}</span>@endif
          </div>
          @if($project->short_description)<p class="item-desc">{{ $project->short_description }}</p>@endif
        </div>
      @endforeach
    </div>
  @elseif($sec === 'certifications' && $user->certifications->isNotEmpty())
    <div class="sec">
      <div class="sec-title">Certifications</div>
      @foreach($user->certifications as $cert)
        <div class="item">
          <div class="item-head">
            <span class="item-title">{{ $cert->title }}</span>
            @if($cert->issue_date)<span class="item-date">{{ $cert->issue_date }}</span>@endif
          </div>
          <div class="item-sub">{{ $cert->issuer }}@if($cert->credential_id) &bull; ID: {{ $cert->credential_id }}@endif</div>
        </div>
      @endforeach
    </div>
  @elseif($sec === 'awards' && $user->awards->isNotEmpty())
    <div class="sec">
      <div class="sec-title">Awards &amp; Honors</div>
      @foreach($user->awards as $award)
        <div class="item">
          <div class="item-head">
            <span class="item-title">{{ $award->title }}</span>
            @if($award->award_date)<span class="item-date">{{ $award->award_date }}</span>@endif
          </div>
          @if($award->issuer)<div class="item-sub">{{ $award->issuer }}</div>@endif
          @if($award->description)<p class="item-desc">{{ $award->description }}</p>@endif
        </div>
      @endforeach
    </div>
  @elseif($sec === 'languages' && $resume->languages)
    <div class="sec">
      <div class="sec-title">Languages</div>
      <p class="summary-text">{{ $resume->languages }}</p>
    </div>
  @endif
@endforeach
