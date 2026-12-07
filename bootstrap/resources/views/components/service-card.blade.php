@props(['service'])

<article class="card">
    <span class="badge">{{ $service->category->name }}</span>
    <h3>{{ $service->name }}</h3>
    <p>{{ $service->description }}</p>
    <p class="price">&#8369;{{ number_format($service->min_price) }} &ndash; &#8369;{{ number_format($service->max_price) }}</p>
</article>
