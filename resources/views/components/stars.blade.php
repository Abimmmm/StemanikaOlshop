@props(['rating' => null, 'count' => null, 'size' => 12])

@php($value = $rating ? (int) round($rating) : 0)
<span class="stars" aria-label="{{ $rating ? number_format($rating, 1) . ' dari 5' : 'Belum ada ulasan' }}">
    @for($i = 1; $i <= 5; $i++)
        <span @class(['stars--muted' => $i > $value])><x-icon name="star" :size="$size" /></span>
    @endfor
</span>
