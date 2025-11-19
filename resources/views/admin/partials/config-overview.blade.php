<div class="col-lg-4 col-md-6">
    <div class="card h-100">
        <div class="card-header pb-0">
            <h6>Configurations overview</h6>
            <p class="text-sm">
                <i class="fa fa-arrow-up text-success" aria-hidden="true"></i>
                <span class="font-weight-bold"></span> System notification
            </p>
        </div>
        <div class="card-body p-3">
            <div class="timeline timeline-one-side">
                @foreach($activities as $activity)
                <div class="timeline-block mb-3">
                    <span class="timeline-step">
                        <i class="material-icons
                            @if($activity->type == 'payment') text-success text-gradient
                            @elseif($activity->type == 'password_reset') text-primary text-gradient
                            @else text-warning text-gradient @endif">
                            @if($activity->type == 'payment') paid
                            @elseif($activity->type == 'password_reset') key
                            @else notifications @endif
                        </i>
                    </span>
                    <div class="timeline-content">
                        <h6 class="text-dark text-sm font-weight-bold mb-0">
                            {{ $activity->user->name ?? 'Unknown User' }} - {{ $activity->description }}
                        </h6>
                        <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">
                            {{ $activity->created_at->format('d M Y g:i A') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
