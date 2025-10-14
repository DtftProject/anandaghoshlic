     @extends('layouts.app')
     @section('content')
     <section class="customBreadcrumb" style="background-image:  url('{{ asset('storage/background-image.jpeg') }}') ">
            <div>Our Eventsss</div>
            <!-- <img src="https://ananda.in/uploads/6837eefd6bf01.jpeg" alt=""> -->
        </section>


    <!-- partial -->

    <div class="section">
        <div class="container">
                        <div class="row">

                <div class="col-lg-12">

                    <div class="row">

                          @forelse($events as $event)
                            <div class="col-xl-4 col-lg-6 col-md-6 mt-3">
                                <div class="bd-news__item big mb-60">
                                    <div class="bd-news__thumb w-img">
                                        <a href="{{ route('front.events.show', ['edit_id' => $event->id]) }}">
                                            <img src="{{ asset('storage/'.$event->image) }}" />
                                        </a>
                                    </div>
                                    <div class="bd-news__content">
                                        <div class="bd-news__meta">


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-calendar-days"></i> {{ $event->date }} Time: {{ $event->time }}</span>
                                            </div>


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-location-dot"></i> {{ $event->location }}</span>
                                            </div>
                                        </div>
                                        <h3 class="bd-news__title"><a href="{{ route('front.events.show', ['edit_id' => $event->id]) }}">{{ $event->title }}T</a></h3>
                                        <div class="bd-description">
                                            <p><p>{{ \Illuminate\Support\Str::limit($event->description, 150) }}</p></p>
                                        </div>
                                        <a class="bd-link__btn" href="{{ route('front.events.show', ['edit_id' => $event->id]) }}">Read More</a>
                                    </div>

                                </div>
\
                            </div>
                          @empty
                                <p>No events found.</p>
                          @endforelse
<!--
                            <div class="col-xl-4 col-lg-6 col-md-6 mt-3">
                                <div class="bd-news__item big mb-60">
                                    <div class="bd-news__thumb w-img">
                                        <a href="events_detailsadf9.html?edit_id=24">
                                            <img src="images/6836ec38144f9.jpg" alt="post">
                                        </a>
                                    </div>
                                    <div class="bd-news__content">
                                        <div class="bd-news__meta">


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-calendar-days"></i>2025-02-12 Time : 10:00</span>
                                            </div>


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-location-dot"></i>Dubai World Trade Centre</span>
                                            </div>
                                        </div>
                                        <h3 class="bd-news__title"><a href="events_detailsadf9.html?edit_id=24">Gulf Food 2025</a></h3>
                                        <div class="bd-description">
                                            <p><p>Ananda Dairy is excited to announce its participation in <strong>Gulfood 2025</strong>, the world's largest annual food and beverage trade exhibition. The event is scheduled from <strong>February 17 to February 21, 2025</strong>, at the Dubai World Trade Centre. You can find Ananda Dairy at <strong>Hall 2, Stand C2-25</strong>, within the Indian Pavilion.</p></p>
                                        </div>
                                        <a class="bd-link__btn" href="events_detailsadf9.html?edit_id=24">Read More</a>
                                    </div>
                                </div>
                            </div>


                            <div class="col-xl-4 col-lg-6 col-md-6 mt-3">
                                <div class="bd-news__item big mb-60">
                                    <div class="bd-news__thumb w-img">
                                        <a href="events_details62db.html?edit_id=23">
                                            <img src="images/6836eb5031743.jpg" alt="post">
                                        </a>
                                    </div>
                                    <div class="bd-news__content">
                                        <div class="bd-news__meta">


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-calendar-days"></i>2025-01-14 Time : 10:00</span>
                                            </div>


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-location-dot"></i>Kherpur, Kherabad, Pilkhuwa, Hapur 245304 (U.P.)</span>
                                            </div>
                                        </div>
                                        <h3 class="bd-news__title"><a href="events_details62db.html?edit_id=23">Ananda Utsav 2025</a></h3>
                                        <div class="bd-description">
                                            <p><p>Ananda Utsav 2025 – where every smile told a story, every cheer echoed togetherness, and every moment became a memory to treasure. ❤ Celebrating the spirit of togetherness and the incredible bond of the Ananda family, the event was a perfect blend of fun, pride, and heartfelt moments. <i>Ananda Utsav</i> is not just a celebration — it’s a tribute to purity, people, and the spirit of togetherness that powers Ananda Dairy.</p></p>
                                        </div>
                                        <a class="bd-link__btn" href="events_details62db.html?edit_id=23">Read More</a>
                                    </div>
                                </div>
                            </div>


                            <div class="col-xl-4 col-lg-6 col-md-6 mt-3">
                                <div class="bd-news__item big mb-60">
                                    <div class="bd-news__thumb w-img">
                                        <a href="events_detailsa33b.html?edit_id=22">
                                            <img src="images/6836e8cd7c3d3.jpg" alt="post">
                                        </a>
                                    </div>
                                    <div class="bd-news__content">
                                        <div class="bd-news__meta">


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-calendar-days"></i>2024-10-31 Time : 10:00</span>
                                            </div>


                                            <div class="bd-news__meta-item">
                                                <span><i class="fa-solid fa-location-dot"></i>Kherpur, Kherabad, Pilkhuwa, Hapur 245304 (U.P.)</span>
                                            </div>
                                        </div>
                                        <h3 class="bd-news__title"><a href="events_detailsa33b.html?edit_id=22">Diwali Celebrations at Ananda!</a></h3>
                                        <div class="bd-description">
                                            <p><p>At Ananda Dairy, Diwali isn’t just a festival of lights; it’s a feeling of togetherness, belonging, and a bond that light up our lives. Each year, our team comes together to create moments that make Ananda Dairy feel like a home away from home.&nbsp;<br><br>Here’s to celebrating togetherness, joy, and the people who make Diwali feel like family. Because at Ananda,&nbsp;</p></p>
                                        </div>
                                        <a class="bd-link__btn" href="events_detailsa33b.html?edit_id=22">Read More</a>
                                    </div>
                                </div>
                            </div> -->



                    </div>



                </div>
                </div>
        </div>


                <div class="container">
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
            @endsection
