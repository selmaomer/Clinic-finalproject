 <nav class="navbar navbar-expand-lg navbar-expand-md bg-blue sticky-top">
            <div class="container">
                <div class="navbar-brand">
                    <a class="fw-bold text-white m-0 text-decoration-none h3" href="./index.html">VCare</a>
                </div>
                <button class="navbar-toggler btn-outline-light border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                    <div class="d-flex gap-3 flex-wrap justify-content-center" role="group">
                        <a type="button" class="btn btn-outline-light navigation--button" href="{{route('home')}}">Home</a>
                        <a type="button" class="btn btn-outline-light navigation--button"
                            href="{{route('front.majors.index')}}">majors</a>
                        <a type="button" class="btn btn-outline-light navigation--button"
                            href="{{route('front.doctors.index')}}">Doctors</a>
                        <a type="button" class="btn btn-outline-light navigation--button" 
                        href="{{route('auth.login')}}">Login
                      </a>
                      @guest('web')
                      <a type="button" class="btn btn-outline-light navigation--button" 
                        href="{{route('auth.login')}}">register
                      </a>
                      @endguest
                       @auth('admin')
                      <a type="button" class="btn btn-outline-light navigation--button" 
                        href="{{route('auth.logout')}}">logout
                      </a>
                      @endauth
                      @auth('web')
                      <a type="button" class="btn btn-outline-light navigation--button" 
                        href="{{route('auth.logout')}}">logout
                      </a>
                      @endauth
                                          </div>
                    </div>
                </div>
            </div>
        </nav>