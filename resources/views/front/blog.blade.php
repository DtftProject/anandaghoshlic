       @extends('layouts.app')
       @section('content')
       <section class="customBreadcrumb" style="background-image: url('{{ asset('storage/background-image.jpeg') }}')">
            <div>Blogs</div>
            <!-- <img src="https://ananda.in/uploads/6837eeea4f4ff.jpeg" alt=""> -->
        </section>


    <!-- partial -->

    <div class="section">
        <div class="container">
            <div class="row">

                <section class="blog-section">
                    <div class="container">
                        <div class="row">
                            @forelse($blogs as $blog)
                                <div class="col-xl-4 col-lg-6 col-md-6 mt-4 mt-md-0">
                                        <div class="bd-news__item big mb-3">
                                            <div class="bd-news__thumb w-img">
                                                <a href="{{ route('front.blog.show', ['edit_id' => $blog->id]) }}">
                                                    <img src="{{ asset('storage/'.$blog->image) }}" alt="img">
                                                </a>
                                            </div>
                                            <div class="bd-news__content">
                                                <h3 class="bd-news__title"> <a href="{{ route('front.blog.show', ['edit_id' => $blog->id]) }}">{{ $blog->title }}</a></h3>
                                                <div class="bd-description">
                                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->description), 150) }}</p>
                                                </div>
                                                <a class="bd-link__btn" href="{{ route('front.blog.show', ['edit_id' => $blog->id]) }}">Read More</a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p>No blog posts available.</p>
                                @endforelse
                                <!-- <div class="col-xl-4 col-lg-6 col-md-6 mt-4 mt-md-0">
                                    <div class="bd-news__item big mb-3">
                                        <div class="bd-news__thumb w-img">
                                            <a href="blog_detailsef81.html?edit_id=13">
                                                <img src="images/66d3441217d63.jpg" alt="img">
                                            </a>
                                        </div>
                                        <div class="bd-news__content">
                                            <h3 class="bd-news__title"><a href="#"><p>The Indian dairy market is quite large, owing to the significant numbers of consumers in each of its states. It doesn’t include milk sales only in different arrangements, like cartons, cans, or packets. Instead, the dairy industry includes butter, cottage cheese, cheese, clarified butter or ghee, and many other milk-based products. As a result, most <a href="../index.html">dairy product manufacturers</a></p></a></h3>
                                            <div class="bd-description">
                                                <p><p>Ananda Dahi is India’s No. 1 Plain Curd. Anand karo!</p><p><strong>The findings of their test determined that Ananda Dahi is India’s No. 1 in the Plain curd category&nbsp;and best for consumption.&nbsp;</strong></p></p>
                                            </div>
                                            <a class="bd-link__btn" href="blog_detailsef81.html?edit_id=13">Read More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-6 col-md-6 mt-4 mt-md-0">
                                    <div class="bd-news__item big mb-3">
                                        <div class="bd-news__thumb w-img">
                                            <a href="blog_details78f4.html?edit_id=19">
                                                <img src="images/66d34373de5a8.png" alt="img">
                                            </a>
                                        </div>
                                        <div class="bd-news__content">
                                            <h3 class="bd-news__title"><a href="#"><p>In recent times, the importance of having access to healthy and sustainable energy sources has become more crucial than ever before. With the rise of respiratory disorders, particularly in rural areas, there is a pressing need to find clean, non-polluting sources of energy. This is where biogas comes in as a viable solution. Not only is biogas a cleaner fuel, but it also requires minimal investment, making it an accessible option for households in rural areas. The production of fuel is possible from 22 kg of cow dung at each biogas plant. This fuel serves cooking needs for 45 days, marking a relief for rural housewives who do not need to use traditional wood or coal as fuel. Biogas adoption is a convenient, safe, and affordable option that ultimately safeguards their health.</p></a></h3>
                                            <div class="bd-description">
                                                <p><p>In recent times, the importance of having access to healthy and sustainable energy sources has become more crucial than ever before. With the rise of respiratory disorders, particularly in rural areas, there is a pressing need to find clean, non-polluting sources of energy. This is where biogas comes in as a viable solution. Not only is biogas a cleaner fuel, but it also requires minimal investment, making it an accessible option for households in rural areas. The production of fuel is possible from 22 kg of cow dung at each biogas plant. This fuel serves cooking needs for 45 days, marking a relief for rural housewives who do not need to use traditional wood or coal as fuel. Biogas adoption is a convenient, safe, and affordable option that ultimately safeguards their health.</p></p>
                                            </div>
                                            <a class="bd-link__btn" href="blog_details78f4.html?edit_id=19">Read More</a>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- <div class="col-xl-4 col-lg-6 col-md-6 mt-4 mt-md-0">
                                    <div class="bd-news__item big mb-3">
                                        <div class="bd-news__thumb w-img">
                                            <a href="blog_details6fbc.html?edit_id=20">
                                                <img src="images/67b8c97f1250e.jpg" alt="img">
                                            </a>
                                        </div>
                                        <div class="bd-news__content">
                                            <h3 class="bd-news__title"><a href="#"><p>When it comes to managing health, it’s easy to get caught up in the latest trends, superfoods, or restrictive diets. But let’s be real – are you really able to sustain these? What if you could find a healthy food option that’s not only nutritious but also delicious, easy to incorporate into your daily routine, and actually helps you stay healthy? If you’re trying to manage a healthy lifestyle, you’re probably aware that it’s not just about calorie counting. It’s about making smarter food choices—choosing the right foods that satisfy your hunger, boost your metabolism, and keep you full longer. This is where Ananda Paneer Spread can be a game-changer.</p><p>Let’s break down why this simple spread is so much more than just a tasty treat.</p></a></h3>
                                            <div class="bd-description">
                                                <p><p>When it comes to managing health, it’s easy to get caught up in the latest trends, superfoods, or restrictive diets. But let’s be real – are you really able to sustain these? What if you could find a healthy food option that’s not only nutritious but also delicious, easy to incorporate into your daily routine, and actually helps you stay healthy? If you’re trying to manage a healthy lifestyle, you’re probably aware that it’s not just about calorie counting. It’s about making smarter food choices—choosing the right foods that satisfy your hunger, boost your metabolism, and keep you full longer. This is where Ananda Paneer Spread can be a game-changer.&nbsp;<br><br>Let’s break down why this simple spread is so much more than just a tasty treat.</p></p>
                                            </div>
                                            <a class="bd-link__btn" href="blog_details6fbc.html?edit_id=20">Read More</a>
                                        </div>
                                    </div>
                                </div> -->
                        </div>
                        </div>
                    </div>
                </section>



                <!-- Newserlet Section Start from here -->
                <section class="newserletSection mt-5">
                    <div class="newserletSectionBg">
                        <div class="container newserletContainer">
                            <div>
                                <div class="newserletTitle">Sign up for Newsletter</div>
                                <div class="newserletInputDiv">
                                    <input type="text" placeholder="Enter Your E-mail Id">
                                    <button>Subscribe</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
@endsection        
