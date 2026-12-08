{{-- Live demo only, for visitors who came in through View demo: switch between the sample accounts. Folds into a small tab so the whole page can be seen. --}}
@if (config('logbook.demo') && session('demo_bar'))
    @php($current = auth()->user()?->role)
    <div class="demo-bar" data-demo-bar>
        <button type="button" class="demo-bar-toggle" aria-expanded="true" aria-controls="demo-bar-body" data-demo-bar-toggle title="Show the demo bar">
            Demo
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <div class="demo-bar-body" id="demo-bar-body">
            <span class="demo-bar-note">Sample data. View as</span>
            <nav class="demo-bar-roles" aria-label="Demo accounts">
                @foreach (['student' => 'Student', 'supervisor' => 'Supervisor', 'coordinator' => 'KP'] as $role => $label)
                    <form method="POST" action="{{ route('demo.enter', $role) }}" data-demo-enter="{{ $role }}">
                        @csrf
                        <button type="submit" @if ($current === $role) aria-current="true" @endif>{{ $label }}</button>
                    </form>
                @endforeach
            </nav>
            <button type="button" class="demo-bar-hide" data-demo-bar-toggle aria-label="Hide the demo bar" title="Hide">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    </div>
@endif
