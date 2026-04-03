<section id="menu" class="menu section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Our Menu</h2>
    <p><span>Check Our</span> <span class="description-title">Yummy Menu</span></p>
  </div><!-- End Section Title -->

  <div class="container">

    <ul class="nav nav-tabs d-flex justify-content-center" data-aos="fade-up" data-aos-delay="100">

      @foreach ($categories as $key=>$category)
        <li class="nav-item">
          <a class="nav-link {{ $key == 0 ? 'active show' : '' }}" data-bs-toggle="tab" data-bs-target="#menu-{{ $category->id }}">
            <h4>{{ $category->name }}</h4>
          </a>
        </li>
      @endforeach
    </ul>


    <div class="tab-content" data-aos="fade-up" data-aos-delay="200">
      @foreach ($categories as $key => $category)
          <div class="tab-pane fade {{ $key == 0 ? 'active show' : '' }}" id="menu-{{ $category->id }}">

          <div class="tab-header text-center">
            <p>Menu</p>
            <h3>{{ $category->name }}</h3>
          </div>

          <div class="row gy-5">

            @forelse ($category->dishes as $dish)
              <div class="col-lg-4 menu-item">
                <a href="{{ asset('uploads/'.$dish->image) }}" class="glightbox"><img src="{{ asset('uploads/'.$dish->image) }}" class="menu-img img-fluid rounded" alt=""></a>
                <h4>{{ $dish->name }}</h4>
                <p class="ingredients">
                  {{ $dish->description }}
                </p>
                @php
                  $price = Number::currency($dish->price, in: 'INR')
                @endphp
                <p class="price">
                  {{ $price }}
                </p>
              </div>
            @empty
              <p>No Dishes available !</p>
            @endforelse
          </div>
        </div><!-- End Dinner Menu Content -->
      @endforeach
    </div>
  </div>
</section><!-- /Menu Section -->



{{-- <li class="nav-item">
        <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#menu-starters">
          <h4>Starters</h4>
        </a>
      </li><!-- End tab nav item -->

      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#menu-breakfast">
          <h4>Breakfast</h4>
        </a><!-- End tab nav item -->

      </li>
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#menu-lunch">
          <h4>Lunch</h4>
        </a>
      </li><!-- End tab nav item -->

      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#menu-dinner">
          <h4>Dinner</h4>
        </a>
      </li><!-- End tab nav item --> --}}


      {{-- <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-2.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-2.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Aut Luia</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $14.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-3.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-3.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Est Eligendi</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $8.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-4.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-4.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-5.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-5.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-6.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-6.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Laboriosam Direva</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $9.95
            </p>
          </div><!-- Menu Item -->

        </div>
      </div><!-- End Starter Menu Content -->

      <div class="tab-pane fade" id="menu-breakfast">

        <div class="tab-header text-center">
          <p>Menu</p>
          <h3>Breakfast</h3>
        </div>

        <div class="row gy-5">

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-1.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-1.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Magnam Tiste</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $5.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-2.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-2.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Aut Luia</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $14.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-3.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-3.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Est Eligendi</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $8.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-4.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-4.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-5.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-5.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-6.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-6.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Laboriosam Direva</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $9.95
            </p>
          </div><!-- Menu Item -->

        </div>
      </div><!-- End Breakfast Menu Content -->

      <div class="tab-pane fade" id="menu-lunch">

        <div class="tab-header text-center">
          <p>Menu</p>
          <h3>Lunch</h3>
        </div>

        <div class="row gy-5">

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-1.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-1.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Magnam Tiste</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $5.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-2.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-2.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Aut Luia</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $14.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-3.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-3.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Est Eligendi</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $8.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-4.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-4.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-5.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-5.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-6.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-6.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Laboriosam Direva</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $9.95
            </p>
          </div><!-- Menu Item -->

        </div>
      </div><!-- End Lunch Menu Content -->

      <div class="tab-pane fade" id="menu-dinner">

        <div class="tab-header text-center">
          <p>Menu</p>
          <h3>Dinner</h3>
        </div>

        <div class="row gy-5">

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-1.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-1.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Magnam Tiste</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $5.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-2.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-2.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Aut Luia</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $14.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-3.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-3.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Est Eligendi</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $8.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-4.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-4.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-5.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-5.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Eos Luibusdam</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $12.95
            </p>
          </div><!-- Menu Item -->

          <div class="col-lg-4 menu-item">
            <a href="{{ asset('user/img/menu/menu-item-6.png') }}" class="glightbox"><img src="{{ asset('user/img/menu/menu-item-6.png') }}" class="menu-img img-fluid" alt=""></a>
            <h4>Laboriosam Direva</h4>
            <p class="ingredients">
              Lorem, deren, trataro, filede, nerada
            </p>
            <p class="price">
              $9.95
            </p>
          </div><!-- Menu Item --> --}}