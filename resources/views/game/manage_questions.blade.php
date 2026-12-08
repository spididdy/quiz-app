@extends('game.layout')

@section('content')
    <h2>Zarządzanie bazą pytań ({{ $totalQuestions }})</h2>
    <p style="color: #cbd5e1; margin-bottom: 16px;">
        Kliknij wybraną kategorię, aby rozwinąć listę pytań posortowaną poziomami (1–5), lub skorzystaj z wyszukiwarki:
    </p>

    @if (session('success'))
        <div style="background: #1e4620; color: #a3e635; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <input
        type="text"
        id="questionSearch"
        placeholder="Szukaj pytania po treści lub odpowiedzi..."
        style="margin-bottom: 20px;"
    >

    <div id="categoriesContainer">
        @foreach ($categories as $category)
            <details class="category-group" style="margin-bottom: 14px; border: 1px solid rgba(243, 156, 18, 0.35); border-radius: 10px; background: rgba(11, 19, 43, 0.75); overflow: hidden;">
                <summary style="padding: 14px 18px; cursor: pointer; font-weight: 700; color: #fbbf24; display: flex; justify-content: space-between; align-items: center; list-style: none;">
                    <span>{{ $category->name }}</span>
                    <span class="group-count" style="font-size: 0.85rem; background: rgba(243, 156, 18, 0.15); border: 1px solid rgba(243, 156, 18, 0.4); padding: 3px 10px; border-radius: 20px;">
                        {{ $category->questions->count() }} pytań
                    </span>
                </summary>

                <div style="padding: 12px 16px 6px 16px; border-top: 1px solid rgba(58, 80, 107, 0.6);">
                    @forelse ($category->questions as $q)
                        <div class="category-card question-item" data-search="{{ mb_strtolower($q->content . ' ' . $q->option_a . ' ' . $q->option_b . ' ' . $q->option_c . ' ' . $q->option_d) }}" style="margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; flex-wrap: wrap;">
                                <div style="flex: 1;">
                                    <small style="color: #f39c12;">
                                        Poziom {{ $q->level }} | Poprawna: <strong>{{ $q->correct_answer }}</strong>
                                    </small>
                                    <h4 style="margin: 6px 0;">{{ $q->content }}</h4>
                                    <small style="color: #cbd5e1;">
                                        A: {{ $q->option_a }} | B: {{ $q->option_b }} | C: {{ $q->option_c }} | D: {{ $q->option_d }}
                                    </small>
                                </div>

                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <a href="{{ route('questions.edit', $q->id) }}" class="btn">Edytuj</a>

                                    <form method="POST" action="{{ route('questions.destroy', $q->id) }}" onsubmit="return confirm('Na pewno usunąć to pytanie?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="background: #991b1b; color: #ffffff;">Usuń</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #94a3b8; margin: 8px 0 14px 0;">Brak pytań w tej kategorii.</p>
                    @endforelse
                </div>
            </details>
        @endforeach
    </div>

    <script>
        document.getElementById('questionSearch').addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            const groups = document.querySelectorAll('.category-group');

            groups.forEach((group) => {
                const items = group.querySelectorAll('.question-item');
                let visibleCount = 0;

                items.forEach((item) => {
                    const text = item.dataset.search || '';
                    const match = text.includes(query);
                    item.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });

                const countBadge = group.querySelector('.group-count');
                if (countBadge) {
                    countBadge.textContent = visibleCount + ' pytań';
                }

                if (query.length > 0) {
                    group.style.display = visibleCount > 0 ? '' : 'none';
                    group.open = visibleCount > 0;
                } else {
                    group.style.display = '';
                    group.open = false;
                }
            });
        });
    </script>
@endsection