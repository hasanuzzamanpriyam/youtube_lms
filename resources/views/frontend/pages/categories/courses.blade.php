@extends('frontend.master')

@section('title', '{{ $category->name }} Courses')

@section('content')
<!-- START BREADCRUMB AREA -->
<section class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb-wrap text-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('frontend.categories') }}">Categories</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                        </ol>
                    </nav>
                    <h1 class="breadcrumb__title">{{ $category->name }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- END BREADCRUMB AREA -->

<!-- START COURSES AREA -->
<section class="course-area pt-90px pb-90px">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="sidebar-wrapper">
                    <div class="sidebar-widget category-widget mb-4">
                        <h4 class="widget-title">Categories</h4>
                        <ul class="category-list">
                            @foreach($all_categories as $cat)
                            <li>
                                <a href="{{ route('frontend.category-courses', $cat->slug) }}" class="{{ $cat->id == $category->id ? 'active' : '' }}">
                                    {{ $cat->name }} <span>({{ $cat->course_count ?? 0 }})</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Course List -->
            <div class="col-lg-9">
                <div class="course-top-bar mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <p class="course-count mb-0">{{ $courses->total() }} courses found</p>
                        </div>
                        <div class="col-md-6">
                            <div class="course-sort text-md-end">
                                <select class="form-select form-select-sm w-auto d-inline-block" id="sortCourses">
                                    <option value="">Sort by: Latest</option>
                                    <option value="price_asc">Price: Low to High</option>
                                    <option value="price_desc">Price: High to Low</option>
                                    <option value="popular">Most Popular</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                @if($courses->count() > 0)
                <div class="row course-grid">
                    @foreach($courses as $course)
                    <div class="col-lg-4 col-md-6">
                        <div class="course-card">
                            <div class="course-thumb">
                                <a href="{{ route('course-details', $course->course_name_slug) }}">
                                    <img src="{{ asset($course->course_image ?? 'frontend/images/course-placeholder.jpg') }}" alt="{{ $course->course_title }}" class="img-fluid">
                                    @if($course->label)
                                    <span class="course-label">{{ $course->label }}</span>
                                    @endif
                                    @if($course->bestseller)
                                    <span class="course-badge bestseller">Bestseller</span>
                                    @endif
                                </a>
                                <div class="course-hover">
                                    <a href="{{ route('course-details', $course->course_name_slug) }}" class="btn theme-btn">View Course</a>
                                </div>
                            </div>
                            <div class="course-content">
                                <div class="course-meta">
                                    <span class="course-category"><i class="la la-tag"></i> {{ $course->category->name ?? 'Uncategorized' }}</span>
                                    <span class="course-rating"><i class="la la-star"></i> 4.5 ({{ rand(10, 500) }})</span>
                                </div>
                                <h3 class="course-title">
                                    <a href="{{ route('course-details', $course->course_name_slug) }}">{{ $course->course_title }}</a>
                                </h3>
                                <div class="course-instructor">
                                    <img src="{{ asset($course->user->photo ?? 'frontend/images/avatar-placeholder.jpg') }}" alt="{{ $course->user->name }}" class="instructor-avatar">
                                    <span>{{ $course->user->name }}</span>
                                </div>
                                <div class="course-bottom">
                                    <div class="course-price">
                                        @if($course->discount_price && $course->discount_price < $course->selling_price)
                                        <span class="current-price">${{ $course->discount_price }}</span>
                                        <span class="original-price">${{ $course->selling_price }}</span>
                                        <span class="discount-badge">-{{ round((1 - $course->discount_price / $course->selling_price) * 100) }}%</span>
                                        @else
                                        <span class="current-price">${{ $course->selling_price }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('course-details', $course->course_name_slug) }}" class="btn theme-btn theme-btn-sm">Enroll Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination-wrap mt-4">
                    {{ $courses->links() }}
                </div>
                @else
                <div class="text-center py-5">
                    <i class="la la-book-open fs-60 text-muted mb-3"></i>
                    <h4>No courses found in this category</h4>
                    <p class="text-muted">Check back later for new courses in <strong>{{ $category->name }}</strong></p>
                    <a href="{{ route('frontend.home') }}" class="btn theme-btn mt-3">Browse All Courses</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- END COURSES AREA -->
@endsection

@push('scripts')
<script>
    document.getElementById('sortCourses')?.addEventListener('change', function() {
        const url = new URL(window.location);
        if (this.value) {
            url.searchParams.set('sort', this.value);
        } else {
            url.searchParams.delete('sort');
        }
        window.location.href = url.toString();
    });
</script>
@endpush