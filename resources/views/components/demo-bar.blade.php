{{-- Live demo only: switch between the sample accounts. Collapsible so it never covers the page. --}}
@if (config('logbook.demo'))
    @php($current = auth()->user()?->role)
    <div class="demo-bar" data-demo-bar>
        <button type="button" class="demo-bar-toggle" aria-expanded="true" data-demo-bar-toggle>Demo</button>
        <div class="demo-bar-body">
            <span class="demo-bar-note">Sample data. View as</span>
            <nav class="demo-bar-roles" aria-label="Demo accounts">
                @foreach (['student' => 'Student', 'supervisor' => 'Supervisor', 'coordinator' => 'Coordinator'] as $role => $label)
                    <form method="POST" action="{{ route('demo.enter', $role) }}" data-demo-enter="{{ $role }}">
                        @csrf
                        <button type="submit" @if ($current === $role) aria-current="true" @endif>{{ $label }}</button>
                    </form>
                @endforeach
            </nav>
        </div>
    </div>
@endif
