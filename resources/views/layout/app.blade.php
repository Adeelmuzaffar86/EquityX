<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>EquityX</title>
	<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css'>
	<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css" />
	<link rel="stylesheet" href="{{ asset('frontend/css/demo.css')}}">
	<link rel="stylesheet" href="{{ asset('frontend/css/style.css')}}">
    @yield('css')
	<style>
		.modal{
			margin-top: 50px;
		}
		@media only screen and (max-width: 600px) {
			.modal{
				margin-top: 100px;
			}	
		}
	</style>
</head>

<body>
	<div class="topBar">
		<div class="container d-flex justify-content-between">
			<div>&nbsp</div>
			<div>
				{{-- <p>Venture capital is now open for investment. <a href="#">Learn more →</a></p> --}}
			</div>
			<div>
				<i class="topBarCloseBtn fa fa-close"></i>
			</div>
		</div>
	</div>
	<header class="header">
		<div class="sub_header container d-flex justify-content-start">
			<div class="d-flex justify-content-between logo_text_div">
				<div class="logo">
					<a href="{{route('home')}}">
						<!-- <img src="" alt=""> -->
						<h2>EQUITYX</h2>
					</a>
				</div>
			</div>
				<div class="d-flex justify-content-between" style="width: 100%">
			<div class="d-flex justify-content-between align-items-baseline" style="width: 100%">
				<div class="nav-bar">
					<nav>
						<ul class="d-flex">
							<li>
								<a class="navs" href="{{route('home')}}">Home</a>
							</li>
							<li>
								<a class="navs" href="{{route('propertiesinvest')}}">Properties</a>
							</li>
							<li>
								<a class="navs" href="{{route('about_us')}}">About Us</a>
							</li>
						</ul>
					</nav>
				</div>
				
				@if (Auth::check() && Auth()->user()->email != config('services.admin.email'))
					<div class="notification_bar">
						<div class="noti_btn_div">
							<button id="noti_btn">
								<i class="fa fa-bell"></i>
								@if ($notifications->contains('status', 'unread'))
									<span class="position-absolute translate-middle bg-danger noti_badge border border-light rounded-circle">
									</span>
								@endif
								{{-- <span class="position-absolute translate-middle bg-danger noti_badge border border-light rounded-circle">
								</span> --}}
							</button>
						</div>
						<div class="noti_menu_div">
							<ul class="dropdown-menu notification_menu" style="display:none">
								@if(count($notifications) > 0)
									@foreach($notifications as $notification)
										@if($notification->user_id == Auth()->id())
											<li class="dropdown-item notifications {{$notification->status}}">
												{{$notification->message}}
											</li>
										@else
										<li class="dropdown-item">
											No Notifications
										</li>
										@endif
									@endforeach
								@else 
								<li class="dropdown-item">
									No Notifications
								</li>
							  	@endif
							</ul>
						</div>
					</div>
					<div class="logout_div">
						<div class="dropdown">
							<button class="dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
							{{substr(Auth()->user()->user_info->first_name,0 ,1)}}{{substr(Auth()->user()->user_info->last_name,0 ,1)}}
						</button>
							<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
								<li>
									<a href="#" class="dropdown-item navs disabled-link" style="font-weight: 600">{{ Auth()->user()->user_info->first_name }}</a>
								</li>
							<li><a class="dropdown-item navs" href="{{route('profile')}}"><i class="fa fa-user"></i> Profile</a></li>
							<li>
								<a data-bs-toggle="modal" data-bs-target="#exampleModal1" class="dropdown-item navs {{Auth()->user()->status == 'Inactive' ? 'disabled-link' : ''}}" href="#">
									<i class="fa fa-plus"></i> Add funds
								</a>
							</li>
							<li><a class="dropdown-item navs" href="{{route('bank_info_edit')}}"><i class="fa fa-bank"></i> Edit Bank Info</a></li>

							<li><a class="dropdown-item navs" href="{{route('logout')}}"><i class="fa fa-power-off"></i> Logout</a></li>
							</ul>
						</div>
					</div>
				@else
					<div class="login_btns_div d-flex justify-content-between">
						<div>
							<a href="{{route('login')}}" class="login_btn">Log in</a>
						</div>
						<div>
							<a href="{{route('registration_form')}}" class="get_started_btn">Get started</a>
						</div>
					</div>
				@endif
				@if (Auth::check() && Auth()->user()->email == config('services.admin.email'))
					<div class="logout_div">
						<div class="dropdown">
							<button class="dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
							MA
							</button>
							<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
								<li>
									<a href="#" class="dropdown-item disabled-link" style="font-weight: 600">Master Admin</a>
								</li>
							<li><a class="dropdown-item" href="{{route('logout')}}"><i class="fa fa-power-off"></i> Logout</a></li>
							</ul>
						</div>
					</div>
				@endif
				
			</div>
			@yield('cross_btn')
		</div>
		</div>
		<div class="nav-bar-mobile_main d-flex justify-content-between">
			<div class="logo">
				<a href="{{route('home')}}">
					<!-- <img src="" alt=""> -->
					<h2>EQUITYX</h2>
				</a>
			</div>
			<div class="nav-bar-mobile">
				<i class="fa fa-bars"></i>
				<i class="fa fa-close" style="display: none"></i>
			</div>
		</div>
	</header>
	<div class="nav-bar-mobile-menu">
		<div class="d-flex justify-content-between pt-4">
			<div class="logo">
				<h2>EQUITYX</h2>
			</div>
			<div class="menuCloseBtn">
				<i class="fa fa-close"></i>
			</div>
		</div>
		<div class="login_btns_div_mobile d-flex justify-content-between mt-3 mb-3">
			<div><a href="{{route('login')}}" class="login_btn_mobile">Log In</a></div>
			<div>
				<a href="#" class="get_started_btn_mobile">Get Started</a>
			</div>
		</div>
		<nav>
			<ul>
				<li>
					<a class="navs" href="{{route('home')}}">Home</a>
				</li>
				<li>
					<a class="navs" href="{{route('propertiesinvest')}}">Properties</a>
				</li>
				<li>
					<a class="navs" href="{{route('about_us')}}">About Us</a>
				</li>
			</ul>
		</nav>
	</div>
	<div class="overlay"></div>
	@yield('content')
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Are you sure?</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					Your progress will not be saved, but you can restart at any time.
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Never mind</button>
					<form action="{{route('home')}}">
                    {{-- @csrf --}}
                        <button type="submit" class="btn btn-primary">Yes, exit</button>
                </form>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Add funds to your account</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
            <form action="{{route('payment_gocardless')}}" method="POST">
                @csrf
				<div class="modal-body">
					<div class="form-group">
                        <input type="number" name="amount" class="form-control add_funds" id="funds" value="{{old('amount')}}" placeholder="Fund Amount">
                    </div>
					{{-- <div class="form-group">
                        <input type="number" name="account_number" class="form-control add_funds" value="2715500356" placeholder="Account Number">
                    </div>
					
					<div class="form-group">
                        <input type="number" name="bank_code" class="form-control add_funds" value="026073150" placeholder="Bank Code">
                    </div> --}}
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Quit</button>
                    <button type="submit" class="btn btn-primary add_fund_btn">Add Funds</button>
				</div>
            </form>
			</div>
		</div>
	</div>
	<footer class="footer">
		<div class="sub_footer container">
			<p>
				EquityX, LLC (“EquityX“) operates a website at EquityX.com and certain mobile apps (the “Platform“). By
				using the Platform, you accept our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
				All images and return and projection figures shown are for illustrative purposes only, may assume
				additional investments over time, and are not actual EquityX customer or model returns or projections.
				Past performance is no guarantee of future results. Any historical returns, expected returns, or
				probability projections may not reflect actual future performance. All securities involve risk and may
				result in partial or total loss. While the data we use from third parties is believed to be reliable, we
				cannot ensure the accuracy or completeness of data provided by investors or other third parties. Neither
				EquityX nor any of its affiliates provide tax advice and do not represent in any manner that the
				outcomes described herein will result in any particular tax consequence. Prospective investors should
				confer with their personal tax advisors regarding the tax consequences based on their particular
				circumstances. Neither EquityX nor any of its affiliates assume responsibility for the tax consequences
				for any investor of any investment. <a href="#">Full Disclosure</a>
			</p>
			<p>
				The publicly filed offering circulars of the issuers sponsored by Rise Companies Corp., not all of which
				may be currently qualified by the Securities and Exchange Commission, may be found at EquityX.com/oc.
				For investors and potential investors who are residents of the State of Washington, please send all
				correspondence, including any questions or comments, to washingtonstate@EquityX.com.
			</p>
			<p>
				EquityX takes any potential security issues seriously, and encourages the responsible and timely
				reporting of unknown security issues. Please send any discovered security concerns to <a
					href="mailto:#">email</a>
			</p>
			<p>
				&copy 2023 EquityX, LLC. All Rights Reserved. eREIT, eFund and eDirect are trademarks of Rise Companies
				Corp. Proudly designed and coded in Washington, D.C.
			</p>
		</div>
	</footer>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js'></script>
	<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js'></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="{{ asset('frontend/js/bootstrap-multi-step-form.js')}}"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
	@yield('js')
	<script>
		
		@if (session('success'))
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 1500
        })
    @endif
    @if (session('error'))
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 1500
        })
    @endif
	@if (session('info'))
        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: '{{ session('info') }}',
            showConfirmButton: false,
            timer: 1500
        })
    @endif
		// Get a reference to the input element
		var fundsInput = document.getElementById("funds");
		var fundsbtn = document.querySelector(".add_fund_btn");
	
		// Add an event listener for the input event
		fundsInput.addEventListener("input", function() {
			var value = parseFloat(fundsInput.value);
	
			if (isNaN(value) || value < 0) {
				// If the value is not a number or is negative, set the input value to an empty string
				fundsInput.value = "";
			}
			if (fundsInput.value.length > 0) {
				fundsbtn.removeAttribute('disabled');
			} else {
				fundsbtn.setAttribute('disabled',true);
			}
		});


		const navs = document.querySelectorAll('.navs');
		window.onload = () => {
			navs.forEach(function(nav) {
				if (window.location.href == nav.href) {
					nav.classList.add('active');
				}
			})
		}
		const closeBtn = document.querySelector('.topBarCloseBtn');
		const closeDiv = document.querySelector('.topBar');

		closeBtn.onclick = () => {
			closeDiv.style.display = 'none';
		}


		window.onscroll = function() {headerSticky()};

		var header = document.querySelector("header");
		var sticky = header.offsetTop;

		function headerSticky() {
		if (window.pageYOffset > sticky) {
			header.classList.add("sticky");
		} else {
			header.classList.remove("sticky");
		}
		}

		const navBarMobileOpenBtn = document.querySelector('.nav-bar-mobile').querySelector('.fa-bars');
		const navBarMobileCloseBtn = document.querySelector('.menuCloseBtn').querySelector('.fa-close');
		const navBarMobileDiv = document.querySelector('.nav-bar-mobile-menu');
		const overlay = document.querySelector('.overlay');
		const topBar = document.querySelector('.topBar');
		const body = document.querySelector('body');

		navBarMobileOpenBtn.onclick = () => {
				navBarMobileDiv.style.top = '0px';
				overlay.style.display = 'block';
				body.classList.add('no-scroll');
		}
		navBarMobileCloseBtn.onclick = () => {
				navBarMobileDiv.style.top = '-100%';
				overlay.style.display = 'none';
				body.classList.remove('no-scroll');
		}
	</script>
	
@if(Auth::check())
	<script>	
		var notificationIcon = document.querySelector('#noti_btn');
		var notificationMenu = document.querySelector('.notification_menu');
		var notifications = document.querySelectorAll('.notifications');
		var notiBadge = document.querySelector('.noti_badge');
		// console.log(notificationMenu);
		document.addEventListener('DOMContentLoaded', function() {
			// notificationIcon.click();
			notificationIcon.onclick = (event) => {

				// event.preventDefault();
				if (notificationMenu.style.display == 'none') {
					// notificationMenu.setAttribute('style','display:block !important;');
					notificationMenu.style.display = 'block';
				} else {
					notificationMenu.style.display = 'none';
					// notificationMenu.setAttribute('style','display:none !important;');
				}
				var xhr = new XMLHttpRequest();
				xhr.open('PUT', '/markasread', true);

				xhr.onload = function () {
					if (xhr.status == 200) {
						notifications.forEach(function(notification) {
							notification.classList.remove('unread');
							notification.classList.add('read');
							if (notiBadge) {
								notiBadge.style.display = 'none';
							}
						})
					}
				};
				xhr.send();
			};
		});
	</script>
		@endif

</body>

</html>