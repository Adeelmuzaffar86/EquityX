@extends('layout.app')
@section('page_name')
Sign Up
@endsection
@section('cross_btn')
<div class="cross_btn">
	<button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
		<i class="fa fa-close"></i>
	</button>
</div>
@endsection
@section('css')
<style>
	.input-group-text {
    cursor: pointer;
}
#togglePassword{
	height: 50px;
}
#togglePassword:hover {
    color: #007bff; /* Change the color on hover */
}
.login_btns_div,.nav-bar{
	display: none !important;
}
@media only screen and (max-width: 600px) {
	h1{
		font-size: 30px !important;
	}
}
</style>
@endsection
@section('content')
	<main>
		<article>
			<div class="container form_main_div">
				<div class="col-8">
					<div class="card mt-3">
						<form action="{{route('registration_form_post')}}" method="POST">
							@csrf 
						<div class="card-body p-1 step">
							<div class="step_1_div steps">
								<div class="heading">
									<h6>
										GETTING STARTED
									</h6>
									<p>
										<i>Tell us a bit about yourself -- we'll create your account and suggest the
											strategy that best fits your goals.</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>What is your email address?</h1>
								</div>
								<div class="input_field">
									<label class="label">EMAIL ADDRESS</label>
									<input type="email" name="email" value="{{old('email')}}" id="email-input" class="form-control input email_input"
										placeholder="example@equityX.com">
										@error('email')
											<span class="text-danger">{{ $message }}</span>
										@enderror
										<div id="alert-box" style="display: none" class="alert alert-danger">Email already exists!</div>

										<p style="color:red;" class="email_error"></p>
								</div>
								<div class="buttons">
									<button type="button" id="1"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_email not_done"
										disabled="">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-2 step" style="display: none">
							<div class="step_2_div steps">
								<div class="heading">
									<h6>
										PASSWORD
									</h6>
									<p>
										<i>Set a secure password to create your account and save your responses.</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>Choose a password</h1>
								</div>
								<div class="input_field">
									<label class="label">CREATE PASSWORD</label>
									<div class="input-group">
										<input type="password" name="password" value="{{ old('password') }}" class="form-control input password_input" id="passwordInput">
										<div class="input-group-append">
											<span class="input-group-text" id="togglePassword">
												<i class="fa fa-eye"></i>
											</span>
										</div>
									</div>
									<p style="color:red;" class="password_error"></p>
								</div>
								<div>
									<p style="color:#878c92;font-size:12px;">
										By continuing you indicate you have reviewed and agree to the <a href="#"
											style="color:#878c92;">Terms of Service</a> and <a href="#"
											style="color:#878c92;">Privacy Policy</a>.
									</p>
								</div>
								<div class="buttons">
									<button type="button" id="2" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="2"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_password not_done"
										disabled="">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-3 step" style="display: none">
							<div class="step_3_div steps">
								<div class="heading">
									<h6>
										HELP US IMPROVE
									</h6>
									<!-- <p>
												<i>Set a secure password to create your account and save your responses.</i>
									</p> -->
								</div>
								<div class="heading_main">
									<h1>How did you hear about EquityX? <span class="optional"><i>(Optional)</i></span>
									</h1>
								</div>
								<div class="input_field_radio mb-3">
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="TV or Radio" {{old('hear') == 'TV or Radio' ? 'checked' : ''}}>
											<span>TV or Radio</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Podcast" {{old('hear') == 'Podcast' ? 'checked' : ''}}>
											<span>Podcast</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Postcard/Mailer" {{old('hear') == 'Postcard/Mailer' ? 'checked' : ''}}>
											<span>Postcard/Mailer</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Social Media Influencer" {{old('hear') == 'Social Media Influencer' ? 'checked' : ''}}>
											<span>Social Media Influencer</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Social Media Ad" {{old('hear') == 'Social Media Ad' ? 'checked' : ''}}>
											<span>Social Media Ad</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Financial Advisor" {{old('hear') == 'Financial Advisor' ? 'checked' : ''}}>
											<span>Financial Advisor</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Newsletter" {{old('hear') == 'Newsletter' ? 'checked' : ''}}>
											<span>Newsletter</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Blog or Article" {{old('hear') == 'Blog or Article' ? 'checked' : ''}}>
											<span>Blog or Article</span>
										</label>
									</div>
									<div class="form-check radio_div">
										<label class="form-check-label">
											<input class="form-check-input radio custom_radio" type="radio"
												name="hear" value="Family or Friend" {{old('hear') == 'Family or Friend' ? 'checked' : ''}}>
											<span>Family or Friend</span>
										</label>
									</div>
									{{-- <div class="form-check radio_div_other">
										<label class="form-check-label">
											<input class="form-check-input radio_other custom_radio" type="radio"
												name="hear" value="Other" {{old('hear') == 'Other' ? 'checked' : ''}}>
											<span>Other</span>
										</label>
									</div> --}}
								</div>
								{{-- <div class="for_other mb-4" style="display:none;">
									<label class="label">PLEASE SPECIFY:</label>
									<input type="text" name="other_input" value="{{old('other_input')}}" class="form-control other_input">
									<p class="other_error" style="color: red; display: none;">Follow up answer is
										required</p>
								</div> --}}
								<div class="buttons">
									<button type="button" id="3" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="3"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_blog not_done"
										disabled="">Continue</button>
									<button type="button" id="3"
										class="next_cs btn btn-sm btn-outline-secondary float-end skip">Skip</button>
								</div>
							</div>
						</div>
						<div class="card-body p-4 step" style="display: none">
							<div class="step_4_div steps">
								<div class="heading">
									<h6>
										EquityX ACCOUNT TYPES
									</h6>
									<!-- <p>
												<i>Set a secure password to create your account and save your responses.</i>
									</p> -->
								</div>
								<div class="heading_main">
									<h1>What kind of account would you like to open?</h1>
								</div>
								<div>
									<p>
										Start creating an account that meets your goals. You can add another at any
										time.
									</p>
								</div>
								<div class="input_field account_type_div">
									<div class="">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio" name="account" value="General investing account" type="radio"
													checked {{old('account') == 'General investing account' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<h5>General investing account</h5>
												<p>A flexible investment account created to help you build long-term
													wealth.
												</p>
												<p>$10 Minimum</p>
											</div>
										</label>
									</div>
									<div style="border-top:none">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio" name="account" value="Retirement account" type="radio" {{old('account') == 'Retirement account' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<h5>
													Retirement account</h5>
												<p>Transfer, rollover, or start a new IRA with tax benefits for your retirement.
												</p>
												<p>$1,000 Minimum</p>
											</div>
										</label>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="4" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="4"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_password done">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-5 step" style="display: none">
							<div class="step_5_div steps">
								<div class="heading">
									<h6>
										INVESTOR PROFILE
									</h6>
								</div>
								<div class="heading_main">
									<h1>What is the primary reason you're interested in investing with EquityX?</h1>
								</div>
								<div class="input_field account_type_div">
									<div class="">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio radio_investor"
													name="primary_reason_interested_in_equityx" value="Diversification" type="radio"
													{{old('primary_reason_interested_in_equityx') == 'Diversification' ? 'checked' : ''}}
													>
											</div>
											<div class="text">
												<h5>Diversification</h5>
												<p>I'm looking to diversify outside of just the stock market</p>
											</div>
										</label>
									</div>
									<div class="" style="border-top:none">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio radio_investor"
													name="primary_reason_interested_in_equityx" value="Income" type="radio"
													{{old('primary_reason_interested_in_equityx') == 'Income' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<h5>Income</h5>
												<p>I'm interested in generating consistent cash flow</p>
											</div>
										</label>
									</div>
									<div class="" style="border-top:none">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio radio_investor"
													name="primary_reason_interested_in_equityx" value="Retirement" type="radio"
													{{old('primary_reason_interested_in_equityx') == 'Retirement' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<h5>Retirement</h5>
												<p>I want to invest towards retirement</p>
											</div>
										</label>
									</div>
									<div class="" style="border-top:none">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio radio_investor"
													name="primary_reason_interested_in_equityx" value="Building wealth" type="radio"
													{{old('primary_reason_interested_in_equityx') == 'Building wealth' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<h5>Building wealth</h5>
												<p>I'm generally interested in building wealth</p>
											</div>
										</label>
									</div>
									<div class="" style="border-top:none">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio radio_investor"
													name="primary_reason_interested_in_equityx" value="Venture capital" type="radio"
													{{old('primary_reason_interested_in_equityx') == 'Venture capital' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<h5>Venture capital</h5>
												<p>I want to invest in high-growth tech companies</p>
											</div>
										</label>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="5" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="5"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_investor not_done">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-6 step" style="display: none">
							<div class="step_6_div steps">
								<div class="heading">
									<h6>
										INVESTOR PROFILE
									</h6>
								</div>
								<div class="heading_main">
									<h1>How much do you typically invest per year?</h1>
								</div>
								<div>
									<p>
										Total across all investment accounts (including 401k, IRA, brokerages, etc). An
										estimate is fine.
									</p>
								</div>
								<div class="input_field account_type_div">
									<div>
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year"
													name="invest_per_year" value="Less than $10K" type="radio"
													{{old('invest_per_year') == 'Less than $10K' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>Less than $10K</p>
											</div>
										</label>
									</div>
									<div>
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year"
													name="invest_per_year" value="$10K - $25K" type="radio"
													{{old('invest_per_year') == '$10K - $25K' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>$10K - $25K</p>
											</div>
										</label>
									</div>
									<div>
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year"
													name="invest_per_year" value="$25K - $100K" type="radio"
													{{old('invest_per_year') == '$25K - $100K' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>$25K - $100K</p>
											</div>
										</label>
									</div>
									<div class="">
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year"
													name="invest_per_year" value="$100K - $250K" type="radio"
													{{old('invest_per_year') == '$100K - $250K' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>$100K - $250K</p>
											</div>
										</label>
									</div>
									<div>
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year"
													name="invest_per_year" value="More than $250K" type="radio"
													{{old('invest_per_year') == 'More than $250K' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>More than $250K</p>
											</div>
										</label>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="6" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="6"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_investor_year not_done">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-7 step" style="display:none">
							<div class="step_7_div steps">
								<div class="heading">
									<h6>
										INVESTOR PROFILE
									</h6>
								</div>
								<div class="heading_main">
									<h1>How long do you plan to hold your EquityX investment?</h1>
								</div>
								<div class="input_field account_type_div">
									<div>
										<label class="d-flex">
											<div>
												<input
													class="form-check-input custom_radio radio_investor_year_time radio_investor_year_time_msg"
													name="how_long_invest" value="Less than 3 years" type="radio"
													{{old('how_long_invest') == 'Less than 3 years' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>Less than 3 years</p>
											</div>
										</label>
									</div>
									<div>
										<label class="d-flex">
											<div>
												<input
													class="form-check-input custom_radio radio_investor_year_time radio_investor_year_time_msg"
													name="how_long_invest" value="3-5 years" type="radio"
													{{old('how_long_invest') == '3-5 years' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>3-5 years</p>
											</div>
										</label>
									</div>
									<div>
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year_time"
													name="how_long_invest" value="6-10 years" type="radio"
													{{old('how_long_invest') == '6-10 years' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>6-10 years</p>
											</div>
										</label>
									</div>
									<div class="">
										<label class="d-flex">
											<div>
												<input class="form-check-input custom_radio radio_investor_year_time"
													name="how_long_invest" value="More than 10 years" type="radio"
													{{old('how_long_invest') == 'More than 10 years' ? 'checked' : ''}}>
											</div>
											<div class="text">
												<p>More than 10 years</p>
											</div>
										</label>
									</div>
									<div>
										<p class="year_msg" style="display:none;">
											<i>
												While EquityX is intended to be a long-term, illiquid investment, we
												offer the ability to withdraw (redeem) your investment at the beginning
												of each quarter (January, April, July, and October).
											</i>
										</p>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="7" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="7"
										class="next_cs btn btn-sm btn-outline-secondary float-end next_investor_year_time not_done">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-8 step" style="display: none">
							<div class="step_8_div steps">
								<div class="heading">
									<h6>
										INVESTOR PROFILE
									</h6>
								</div>
								<div class="heading_main">
									<h1>Which best describes your investing style?</h1>
								</div>
								<div class="input_field account_type_div">
									<div class="">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input type="radio"
													class="form-check-input custom_radio input_invs_style" name="investing_style"
													{{old('investing_style') == 'I am more hands-o' ? 'checked' : ''}}
													value="I am more hands-on" checked>
											</div>
											<div class="text">
												<h5>I am more hands-on</h5>
												<p>I like to play an active role in my portfolio’s allocation and
													regularly
													engage with reporting and analysis around my investments.</p>
											</div>
										</label>
									</div>
									<div class="" style="border-top:none">
										<label
											class="d-flex align-items-center justify-content-start account_type_sub_div">
											<div>
												<input class="form-check-input custom_radio input_invs_style" name="investing_style"
												{{old('investing_style') == 'I am more hands-off' ? 'checked' : ''}}
												value="I am more hands-off"
													type="radio">
											</div>
											<div class="text">
												<h5>I am more hands-off</h5>
												<p>I prefer to follow best practices or the guidance of experts and tend
													to
													take a back seat when it comes to managing my portfolio.</p>
											</div>
										</label>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="8" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="8"
										class="next_cs btn btn-sm btn-outline-secondary float-end btn_invs_style not_done"
										disabled>Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-9 step" style="display: none">
							<div class="step_9_div steps">
								<div class="heading">
									<h6>
										PLAN SELECTION
									</h6>
								</div>
								<div class="heading_main">
									<h1>Based on your answers, we recommend the supplemental income plan for you.</h1>
								</div>
								<div>
									<p>
										Select a plan for now. You can change this later.
									</p>
								</div>
								<div class="input_field plan_selection">
									<div class="for_hover">
										<label
											class="d-flex align-items-center justify-content-start plan_selection_sub_div">
											<input id="9" class="next_cs" type="radio" name="income_plan" {{old('income_plan') == 'Supplemental income' ? 'checked' : ''}}
											 style="display:none;" value="Supplemental income">
											<div class="icon">
												<i class="fa fa-dollar"></i>
											</div>
											<div class="text">
												<h5>Supplemental income</h5>
												<p>Create an attractive, consistent income stream. This plan is weighted
													toward private credit assets, with some real estate assets.</p>
											</div>
											<div class="icon2">
												<i class="fa fa-angle-right"></i>
											</div>
										</label>
									</div>
									<div>
										<label class="label">
											Other Plans
										</label>
									</div>
									<div class="for_hover">
										<label
											class="d-flex align-items-center justify-content-start plan_selection_sub_div">
											<input id="9" class="next_cs" type="radio" name="income_plan" {{old('income_plan') == 'Balanced investing' ? 'checked' : ''}}
											 style="display:none;" value="Balanced investing">
											<div class="icon">
												<i class="fa fa-balance-scale"></i>
											</div>
											<div class="text">
												<h5>Balanced investing</h5>
												<p>
													Build wealth confidently with increased diversification. This plan
													includes a blend of real estate and private credit assets.
												</p>
											</div>
											<div class="icon2">
												<i class="fa fa-angle-right"></i>
											</div>
										</label>
									</div>
									<div class="for_hover">
										<label
											class="d-flex align-items-center justify-content-start plan_selection_sub_div">
											<input id="9" class="next_cs" type="radio" name="income_plan" {{old('income_plan') == 'Long-term growth' ? 'checked' : ''}}
											 style="display:none;" value="Long-term growth">
											<div class="icon">
												<i class="fa fa-tree"></i>
											</div>
											<div class="text">
												<h5>Long-term growth</h5>
												<p>Pursue superior overall returns over the long term. This plan is
													focused only on real estate assets.</p>
											</div>
											<div class="icon2">
												<i class="fa fa-angle-right"></i>
											</div>
										</label>
									</div>
									<div class="for_hover">
										<label
											class="d-flex align-items-center justify-content-start plan_selection_sub_div">
											<input id="9" class="next_cs" type="radio" name="income_plan" {{old('income_plan') == 'Venture capital' ? 'checked' : ''}}
											 style="display:none;" value="Venture capital">
											<div class="icon">
												<i class="fa fa-dashcube"></i>
											</div>
											<div class="text">
												<h5>Venture capital</h5>
												<p>Invest early in the next generation of great tech companies. This
													plan is focused on venture capital assets.</p>
											</div>
											<div class="icon2">
												<i class="fa fa-angle-right"></i>
											</div>
										</label>
									</div>

								</div>
								<div class="buttons mt-3">
									<button type="button" id="9" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									{{-- <button type="button" id="9"
										class="next_cs btn btn-sm btn-outline-secondary float-end">Continue</button> --}}
								</div>
							</div>
						</div>
						<div class="card-body p-10 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_12_div steps">
								<div class="heading">
									<p>
										<i>Let's finish getting your account set up.</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>What is your legal name?</h1>
								</div>
								<div class="input_field legal_name">
									<div class="d-flex justify-content-between">
										<div class="form-group name_input_fields_div">
											<label>FIRST NAME</label>
											<input type="text" name="first_name" value="{{old('first_name')}}" class="form-control first_name_field">
										</div>
										<div class="form-group name_input_fields_div">
											<label>LAST NAME</label>
											<input type="text" name="last_name" value="{{old('last_name')}}" class="form-control last_name_field">
										</div>
									</div>

								</div>
								<div class="buttons mt-3">
									<!-- <button id="12" class="back_cs btn btn-sm btn-outline-warning">Back</button> -->
									<button type="button" id="10"
										class="next_cs btn btn-sm btn-outline-secondary names_btn float-end not_done"
										disabled>Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-11 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_12_div steps">
								<div class="heading">
									<p>
										<i>We currently only accept investment from US residents.</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>Please confirm the following:</h1>
								</div>
								<div class="input_field legal_name">
									<div>
										<div class="form-group citizen_input_fields_div mb-3">
											<label>COUNTRY OF CITIZENSHIP</label>
											{{-- <select class="form-control country_citizen_select" name="country_citizenship">
												<option value="" disabled selected>SELECT COUNTRY OF CITIZENSHIP
												</option>
												<option value="country_citizenship" {{old('country_citizenship') == 'country_citizenship' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_citizenship" {{old('country_citizenship') == 'country_citizenship' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_citizenship" {{old('country_citizenship') == 'country_citizenship' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_citizenship" {{old('country_citizenship') == 'country_citizenship' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_citizenship" {{old('country_citizenship') == 'country_citizenship' ? 'selected' : ''}}>dhsaj</option>
											</select> --}}
											<select class="form-control country_citizen_select" name="country_citizenship">
												<option value="" disabled selected>SELECT COUNTRY OF CITIZENSHIP
												</option>
												<option {{ old('country_citizenship') == 'Afghanistan' ? 'selected' : '' }} value="Afghanistan">Afghanistan
												</option>
												<option {{ old('country_citizenship') == 'Åland Islands' ? 'selected' : '' }} value="Åland Islands">Åland
													Islands</option>
												<option {{ old('country_citizenship') == 'Albania' ? 'selected' : '' }} value="Albania">Albania</option>
												<option {{ old('country_citizenship') == 'Algeria' ? 'selected' : '' }} value="Algeria">Algeria</option>
												<option {{ old('country_citizenship') == 'American Samoa' ? 'selected' : '' }} value="American Samoa">American
													Samoa</option>
												<option {{ old('country_citizenship') == 'Andorra' ? 'selected' : '' }} value="Andorra">Andorra</option>
												<option {{ old('country_citizenship') == 'Angola' ? 'selected' : '' }} value="Angola">Angola</option>
												<option {{ old('country_citizenship') == 'Anguilla' ? 'selected' : '' }} value="Anguilla">Anguilla</option>
												<option {{ old('country_citizenship') == 'Antarctica' ? 'selected' : '' }} value="Antarctica">Antarctica
												</option>
												<option {{ old('country_citizenship') == 'Antigua and Barbuda' ? 'selected' : '' }}
													value="Antigua and Barbuda">Antigua and Barbuda</option>
												<option {{ old('country_citizenship') == 'Argentina' ? 'selected' : '' }} value="Argentina">Argentina</option>
												<option {{ old('country_citizenship') == 'Armenia' ? 'selected' : '' }} value="Armenia">Armenia</option>
												<option {{ old('country_citizenship') == 'Aruba' ? 'selected' : '' }} value="Aruba">Aruba</option>
												<option {{ old('country_citizenship') == 'Australia' ? 'selected' : '' }} value="Australia">Australia</option>
												<option {{ old('country_citizenship') == 'Austria' ? 'selected' : '' }} value="Austria">Austria</option>
												<option {{ old('country_citizenship') == 'Azerbaijan' ? 'selected' : '' }} value="Azerbaijan">Azerbaijan
												</option>
												<option {{ old('country_citizenship') == 'Bahamas' ? 'selected' : '' }} value="Bahamas">Bahamas</option>
												<option {{ old('country_citizenship') == 'Bahrain' ? 'selected' : '' }} value="Bahrain">Bahrain</option>
												<option {{ old('country_citizenship') == 'Bangladesh' ? 'selected' : '' }} value="Bangladesh">Bangladesh
												</option>
												<option {{ old('country_citizenship') == 'Barbados' ? 'selected' : '' }} value="Barbados">Barbados</option>
												<option {{ old('country_citizenship') == 'Belarus' ? 'selected' : '' }} value="Belarus">Belarus</option>
												<option {{ old('country_citizenship') == 'Belgium' ? 'selected' : '' }} value="Belgium">Belgium</option>
												<option {{ old('country_citizenship') == 'Belize' ? 'selected' : '' }} value="Belize">Belize</option>
												<option {{ old('country_citizenship') == 'Benin' ? 'selected' : '' }} value="Benin">Benin</option>
												<option {{ old('country_citizenship') == 'Bermuda' ? 'selected' : '' }} value="Bermuda">Bermuda</option>
												<option {{ old('country_citizenship') == 'Bhutan' ? 'selected' : '' }} value="Bhutan">Bhutan</option>
												<option {{ old('country_citizenship') == 'Bolivia Plurinational State of' ? 'selected' : '' }}
													value="Bolivia Plurinational State of">Bolivia, Plurinational State of</option>
												<option {{ old('country_citizenship') == 'Bonaire Sint Eustatius and Saba' ? 'selected' : '' }}
													value="Bonaire Sint Eustatius and Saba">Bonaire, Sint Eustatius and Saba</option>
												<option {{ old('country_citizenship') == 'Bosnia and Herzegovina' ? 'selected' : '' }}
													value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
												<option {{ old('country_citizenship') == 'Botswana' ? 'selected' : '' }} value="Botswana">Botswana</option>
												<option {{ old('country_citizenship') == 'Bouvet Island' ? 'selected' : '' }} value="Bouvet Island">Bouvet
													Island</option>
												<option {{ old('country_citizenship') == 'Brazil' ? 'selected' : '' }} value="Brazil">Brazil</option>
												<option {{ old('country_citizenship') == 'British Indian Ocean Territory' ? 'selected' : '' }}
													value="British Indian Ocean Territory">British Indian Ocean Territory</option>
												<option {{ old('country_citizenship') == 'Brunei Darussalam' ? 'selected' : '' }} value="Brunei Darussalam">
													Brunei Darussalam</option>
												<option {{ old('country_citizenship') == 'Bulgaria' ? 'selected' : '' }} value="Bulgaria">Bulgaria</option>
												<option {{ old('country_citizenship') == 'Burkina Faso' ? 'selected' : '' }} value="Burkina Faso">Burkina Faso
												</option>
												<option {{ old('country_citizenship') == 'Burundi' ? 'selected' : '' }} value="Burundi">Burundi</option>
												<option {{ old('country_citizenship') == 'Cambodia' ? 'selected' : '' }} value="Cambodia">Cambodia</option>
												<option {{ old('country_citizenship') == 'Cameroon' ? 'selected' : '' }} value="Cameroon">Cameroon</option>
												<option {{ old('country_citizenship') == 'Canada' ? 'selected' : '' }} value="Canada">Canada</option>
												<option {{ old('country_citizenship') == 'Cape Verde' ? 'selected' : '' }} value="Cape Verde">Cape Verde
												</option>
												<option {{ old('country_citizenship') == 'Cayman Islands' ? 'selected' : '' }} value="Cayman Islands">Cayman
													Islands</option>
												<option {{ old('country_citizenship') == 'Central African Republic' ? 'selected' : '' }}
													value="Central African Republic">Central African Republic</option>
												<option {{ old('country_citizenship') == 'Chad' ? 'selected' : '' }} value="Chad">Chad</option>
												<option {{ old('country_citizenship') == 'Chile' ? 'selected' : '' }} value="Chile">Chile</option>
												<option {{ old('country_citizenship') == 'China' ? 'selected' : '' }} value="China">China</option>
												<option {{ old('country_citizenship') == 'Christmas Island' ? 'selected' : '' }} value="Christmas Island">
													Christmas Island</option>
												<option {{ old('country_citizenship') == 'Cocos ' ? 'selected' : '' }} value="Cocos (Keeling) Islands">Cocos
													(Keeling) Islands</option>
												<option {{ old('country_citizenship') == 'Colombia' ? 'selected' : '' }} value="Colombia">Colombia</option>
												<option {{ old('country_citizenship') == 'Comoros' ? 'selected' : '' }} value="Comoros">Comoros</option>
												<option {{ old('country_citizenship') == 'Congo' ? 'selected' : '' }} value="Congo">Congo</option>
												<option {{ old('country_citizenship') == 'Congo the Democratic Republic of the' ? 'selected' : '' }}
													value="Congo the Democratic Republic of the">Congo, the Democratic Republic of the</option>
												<option {{ old('country_citizenship') == 'Cook Islands' ? 'selected' : '' }} value="Cook Islands">Cook Islands
												</option>
												<option {{ old('country_citizenship') == 'Costa Rica' ? 'selected' : '' }} value="Costa Rica">Costa Rica
												</option>
												<option {{ old('country_citizenship') == 'Côte d' ? 'selected' : '' }} value="Côte d'Ivoire">Côte d'Ivoire
												</option>
												<option {{ old('country_citizenship') == 'Croatia' ? 'selected' : '' }} value="Croatia">Croatia</option>
												<option {{ old('country_citizenship') == 'Croatia' ? 'selected' : '' }} value="Croatia">Cuba</option>
												<option {{ old('country_citizenship') == 'Curaçao' ? 'selected' : '' }} value="Curaçao">Curaçao</option>
												<option {{ old('country_citizenship') == 'Cyprus' ? 'selected' : '' }} value="Cyprus">Cyprus</option>
												<option {{ old('country_citizenship') == 'Czech Republic' ? 'selected' : '' }} value="Czech Republic">Czech
													Republic</option>
												<option {{ old('country_citizenship') == 'Denmark' ? 'selected' : '' }} value="Denmark">Denmark</option>
												<option {{ old('country_citizenship') == 'Djibouti' ? 'selected' : '' }} value="Djibouti">Djibouti</option>
												<option {{ old('country_citizenship') == 'Dominica' ? 'selected' : '' }} value="Dominica">Dominica</option>
												<option {{ old('country_citizenship') == 'Dominican Republic' ? 'selected' : '' }} value="Dominican Republic">
													Dominican Republic</option>
												<option {{ old('country_citizenship') == 'Ecuador' ? 'selected' : '' }} value="Ecuador">Ecuador</option>
												<option {{ old('country_citizenship') == 'Egypt' ? 'selected' : '' }} value="Egypt">Egypt</option>
												<option {{ old('country_citizenship') == 'El Salvador' ? 'selected' : '' }} value="El Salvador">El Salvador
												</option>
												<option {{ old('country_citizenship') == 'Equatorial Guinea' ? 'selected' : '' }} value="Equatorial Guinea">
													Equatorial Guinea</option>
												<option {{ old('country_citizenship') == 'Eritrea' ? 'selected' : '' }} value="Eritrea">Eritrea</option>
												<option {{ old('country_citizenship') == 'Estonia' ? 'selected' : '' }} value="Estonia">Estonia</option>
												<option {{ old('country_citizenship') == 'Ethiopia' ? 'selected' : '' }} value="Ethiopia">Ethiopia</option>
												<option {{ old('country_citizenship') == 'Falkland' ? 'selected' : '' }} value="Falkland">Falkland Islands
													(Malvinas)</option>
												<option {{ old('country_citizenship') == 'Faroe' ? 'selected' : '' }} value="Faroe">Faroe Islands</option>
												<option {{ old('country_citizenship') == 'Fiji' ? 'selected' : '' }} value="Fiji">Fiji</option>
												<option {{ old('country_citizenship') == 'Finland' ? 'selected' : '' }} value="Finland">Finland</option>
												<option {{ old('country_citizenship') == 'France' ? 'selected' : '' }} value="France">France</option>
												<option {{ old('country_citizenship') == 'French' ? 'selected' : '' }} value="French">French Guiana</option>
												<option {{ old('country_citizenship') == 'French' ? 'selected' : '' }} value="French">French Polynesia
												</option>
												<option {{ old('country_citizenship') == 'French' ? 'selected' : '' }} value="French">French Southern
													Territories</option>
												<option {{ old('country_citizenship') == 'Gabon' ? 'selected' : '' }} value="Gabon">Gabon</option>
												<option {{ old('country_citizenship') == 'Gambia' ? 'selected' : '' }} value="Gambia">Gambia</option>
												<option {{ old('country_citizenship') == 'Georgia' ? 'selected' : '' }} value="Georgia">Georgia</option>
												<option {{ old('country_citizenship') == 'Germany' ? 'selected' : '' }} value="Germany">Germany</option>
												<option {{ old('country_citizenship') == 'Ghana' ? 'selected' : '' }} value="Ghana">Ghana</option>
												<option {{ old('country_citizenship') == 'Gibraltar' ? 'selected' : '' }} value="Gibraltar">Gibraltar</option>
												<option {{ old('country_citizenship') == 'Greece' ? 'selected' : '' }} value="Greece">Greece</option>
												<option {{ old('country_citizenship') == 'Greenland' ? 'selected' : '' }} value="Greenland">Greenland</option>
												<option {{ old('country_citizenship') == 'Grenada' ? 'selected' : '' }} value="Grenada">Grenada</option>
												<option {{ old('country_citizenship') == 'Guadeloupe' ? 'selected' : '' }} value="Guadeloupe">Guadeloupe
												</option>
												<option {{ old('country_citizenship') == 'Guam' ? 'selected' : '' }} value="Guam">Guam</option>
												<option {{ old('country_citizenship') == 'Guatemala' ? 'selected' : '' }} value="Guatemala">Guatemala
												</option>
												<option {{ old('country_citizenship') == 'Guernsey' ? 'selected' : '' }} value="Guernsey">Guernsey</option>
												<option {{ old('country_citizenship') == 'Guinea' ? 'selected' : '' }} value="Guinea">Guinea</option>
												<option {{ old('country_citizenship') == 'Guinea' ? 'selected' : '' }} value="Guinea">Guinea-Bissau</option>
												<option {{ old('country_citizenship') == 'Guyana' ? 'selected' : '' }} value="Guyana">Guyana</option>
												<option {{ old('country_citizenship') == 'Haiti' ? 'selected' : '' }} value="Haiti">Haiti</option>
												<option {{ old('country_citizenship') == 'Heard Island and McDonald Islands' ? 'selected' : '' }}
													value="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
												<option {{ old('country_citizenship') == 'Holy See ' ? 'selected' : '' }}
													value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
												<option {{ old('country_citizenship') == 'Honduras' ? 'selected' : '' }} value="Honduras">Honduras</option>
												<option {{ old('country_citizenship') == 'Hong' ? 'selected' : '' }} value="Hong">Hong Kong</option>
												<option {{ old('country_citizenship') == 'Hungary' ? 'selected' : '' }} value="Hungary">Hungary</option>
												<option {{ old('country_citizenship') == 'Iceland' ? 'selected' : '' }} value="Iceland">Iceland</option>
												<option {{ old('country_citizenship') == 'India' ? 'selected' : '' }} value="India">India</option>
												<option {{ old('country_citizenship') == 'Indonesia' ? 'selected' : '' }} value="Indonesia">Indonesia
												</option>
												<option {{ old('country_citizenship') == 'Iran Islamic Republic ofIran' ? 'selected' : '' }}
													value="Iran Islamic Republic ofIran">Iran, Islamic Republic of</option>
												<option {{ old('country_citizenship') == 'Iraq' ? 'selected' : '' }} value="Iraq">Iraq</option>
												<option {{ old('country_citizenship') == 'Ireland' ? 'selected' : '' }} value="Ireland">Ireland</option>
												<option {{ old('country_citizenship') == 'Isle' ? 'selected' : '' }} value="Isle">Isle of Man</option>
												<option {{ old('country_citizenship') == 'Israel' ? 'selected' : '' }} value="Israel">Israel</option>
												<option {{ old('country_citizenship') == 'Italy' ? 'selected' : '' }} value="Italy">Italy</option>
												<option {{ old('country_citizenship') == 'Jamaica' ? 'selected' : '' }} value="Jamaica">Jamaica</option>
												<option {{ old('country_citizenship') == 'Japan' ? 'selected' : '' }} value="Japan">Japan</option>
												<option {{ old('country_citizenship') == 'Jersey' ? 'selected' : '' }} value="Jersey">Jersey</option>
												<option {{ old('country_citizenship') == 'Jordan' ? 'selected' : '' }} value="Jordan">Jordan</option>
												<option {{ old('country_citizenship') == 'Kazakhstan' ? 'selected' : '' }} value="Kazakhstan">Kazakhstan
												</option>
												<option {{ old('country_citizenship') == 'Kenya' ? 'selected' : '' }} value="Kenya">Kenya</option>
												<option {{ old('country_citizenship') == 'Kiribati' ? 'selected' : '' }} value="Kiribati">Kiribati</option>
												<option {{ old('country_citizenship') == 'Korea Democratic People' ? 'selected' : '' }}
													value="Korea Democratic People's Republic of">Korea, Democratic People's Republic of</option>
												<option {{ old('country_citizenship') == 'Korea Republic of' ? 'selected' : '' }} value="Korea Republic of">
													Korea, Republic of</option>
												<option {{ old('country_citizenship') == 'Kuwait' ? 'selected' : '' }} value="Kuwait">Kuwait</option>
												<option {{ old('country_citizenship') == 'Kyrgyzstan' ? 'selected' : '' }} value="Kyrgyzstan">Kyrgyzstan
												</option>
												<option {{ old('country_citizenship') == 'Lao People' ? 'selected' : '' }}
													value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
												<option {{ old('country_citizenship') == 'Latvia' ? 'selected' : '' }} value="Latvia">Latvia</option>
												<option {{ old('country_citizenship') == 'Lebanon' ? 'selected' : '' }} value="Lebanon">Lebanon</option>
												<option {{ old('country_citizenship') == 'Lesotho' ? 'selected' : '' }} value="Lesotho">Lesotho</option>
												<option {{ old('country_citizenship') == 'Liberia' ? 'selected' : '' }} value="Liberia">Liberia</option>
												<option {{ old('country_citizenship') == 'Libya' ? 'selected' : '' }} value="Libya">Libya</option>
												<option {{ old('country_citizenship') == 'Liechtenstein' ? 'selected' : '' }} value="Liechtenstein">
													Liechtenstein</option>
												<option {{ old('country_citizenship') == 'Lithuania' ? 'selected' : '' }} value="Lithuania">Lithuania
												</option>
												<option {{ old('country_citizenship') == 'Luxembourg' ? 'selected' : '' }} value="Luxembourg">Luxembourg
												</option>
												<option {{ old('country_citizenship') == 'Macao' ? 'selected' : '' }} value="Macao">Macao</option>
												<option {{ old('country_citizenship') == 'Macedonia the former Yugoslav Republic of' ? 'selected' : '' }}
													value="Macedonia the former Yugoslav Republic of">Macedonia, the former Yugoslav Republic of
												</option>
												<option {{ old('country_citizenship') == 'Madagascar' ? 'selected' : '' }} value="Madagascar">Madagascar
												</option>
												<option {{ old('country_citizenship') == 'Malawi' ? 'selected' : '' }} value="Malawi">Malawi</option>
												<option {{ old('country_citizenship') == 'Malaysia' ? 'selected' : '' }} value="Malaysia">Malaysia</option>
												<option {{ old('country_citizenship') == 'Maldives' ? 'selected' : '' }} value="Maldives">Maldives</option>
												<option {{ old('country_citizenship') == 'Mali' ? 'selected' : '' }} value="Mali">Mali</option>
												<option {{ old('country_citizenship') == 'Malta' ? 'selected' : '' }} value="Malta">Malta</option>
												<option {{ old('country_citizenship') == 'Marshall Islands' ? 'selected' : '' }} value="Marshall Islands">
													Marshall Islands</option>
												<option {{ old('country_citizenship') == 'Martinique' ? 'selected' : '' }} value="Martinique">Martinique
												</option>
												<option {{ old('country_citizenship') == 'Mauritania' ? 'selected' : '' }} value="Mauritania">Mauritania
												</option>
												<option {{ old('country_citizenship') == 'Mauritius' ? 'selected' : '' }} value="Mauritius">Mauritius
												</option>
												<option {{ old('country_citizenship') == 'Mayotte' ? 'selected' : '' }} value="Mayotte">Mayotte</option>
												<option {{ old('country_citizenship') == 'Mexico' ? 'selected' : '' }} value="Mexico">Mexico</option>
												<option {{ old('country_citizenship') == 'Micronesia Federated States of' ? 'selected' : '' }}
													value="Micronesia Federated States of">Micronesia, Federated States of</option>
												<option {{ old('country_citizenship') == 'Moldova Republic of' ? 'selected' : '' }}
													value="Moldova Republic of">Moldova, Republic of</option>
												<option {{ old('country_citizenship') == 'Monaco' ? 'selected' : '' }} value="Monaco">Monaco</option>
												<option {{ old('country_citizenship') == 'Mongolia' ? 'selected' : '' }} value="Mongolia">Mongolia</option>
												<option {{ old('country_citizenship') == 'Montenegro' ? 'selected' : '' }} value="Montenegro">Montenegro
												</option>
												<option {{ old('country_citizenship') == 'Montserrat' ? 'selected' : '' }} value="Montserrat">Montserrat
												</option>
												<option {{ old('country_citizenship') == 'Morocco' ? 'selected' : '' }} value="Morocco">Morocco</option>
												<option {{ old('country_citizenship') == 'Mozambique' ? 'selected' : '' }} value="Mozambique">Mozambique
												</option>
												<option {{ old('country_citizenship') == 'Myanmar' ? 'selected' : '' }} value="Myanmar">Myanmar</option>
												<option {{ old('country_citizenship') == 'Namibia' ? 'selected' : '' }} value="Namibia">Namibia</option>
												<option {{ old('country_citizenship') == 'Nauru' ? 'selected' : '' }} value="Nauru">Nauru</option>
												<option {{ old('country_citizenship') == 'Nepal' ? 'selected' : '' }} value="Nepal">Nepal</option>
												<option {{ old('country_citizenship') == 'Netherlands' ? 'selected' : '' }} value="Netherlands">Netherlands
												</option>
												<option {{ old('country_citizenship') == 'New Caledonia' ? 'selected' : '' }} value="New Caledonia">New
													Caledonia</option>
												<option {{ old('country_citizenship') == 'New Zealand' ? 'selected' : '' }} value="New Zealand">New Zealand
												</option>
												<option {{ old('country_citizenship') == 'Nicaragua' ? 'selected' : '' }} value="Nicaragua">Nicaragua
												</option>
												<option {{ old('country_citizenship') == 'Niger' ? 'selected' : '' }} value="Niger">Niger</option>
												<option {{ old('country_citizenship') == 'Nigeria' ? 'selected' : '' }} value="Nigeria">Nigeria</option>
												<option {{ old('country_citizenship') == 'Niue' ? 'selected' : '' }} value="Niue">Niue</option>
												<option {{ old('country_citizenship') == 'Norfolk Island' ? 'selected' : '' }} value="Norfolk Island">Norfolk
													Island</option>
												<option {{ old('country_citizenship') == 'Northern Mariana Islands' ? 'selected' : '' }}
													value="Northern Mariana Islands">Northern Mariana Islands</option>
												<option {{ old('country_citizenship') == 'Norway' ? 'selected' : '' }} value="Norway">Norway</option>
												<option {{ old('country_citizenship') == 'Oman' ? 'selected' : '' }} value="Oman">Oman</option>
												<option {{ old('country_citizenship') == 'Pakistan' ? 'selected' : '' }} value="Pakistan">Pakistan</option>
												<option {{ old('country_citizenship') == 'Palau' ? 'selected' : '' }} value="Palau">Palau</option>
												<option {{ old('country_citizenship') == 'Palestinian Territory Occupied' ? 'selected' : '' }}
													value="Palestinian Territory Occupied">Palestinian Territory, Occupied</option>
												<option {{ old('country_citizenship') == 'Panama' ? 'selected' : '' }} value="Panama">Panama</option>
												<option {{ old('country_citizenship') == 'Papua New Guinea' ? 'selected' : '' }} value="Papua New Guinea">
													Papua New Guinea</option>
												<option {{ old('country_citizenship') == 'Paraguay' ? 'selected' : '' }} value="Paraguay">Paraguay</option>
												<option {{ old('country_citizenship') == 'Peru' ? 'selected' : '' }} value="Peru">Peru</option>
												<option {{ old('country_citizenship') == 'Philippines' ? 'selected' : '' }} value="Philippines">Philippines
												</option>
												<option {{ old('country_citizenship') == 'Pitcairn' ? 'selected' : '' }} value="Pitcairn">Pitcairn</option>
												<option {{ old('country_citizenship') == 'Poland' ? 'selected' : '' }} value="Poland">Poland</option>
												<option {{ old('country_citizenship') == 'Portugal' ? 'selected' : '' }} value="Portugal">Portugal</option>
												<option {{ old('country_citizenship') == 'Puerto' ? 'selected' : '' }} value="Puerto">Puerto Rico</option>
												<option {{ old('country_citizenship') == 'Qatar' ? 'selected' : '' }} value="Qatar">Qatar</option>
												<option {{ old('country_citizenship') == 'Réunion' ? 'selected' : '' }} value="Réunion">Réunion</option>
												<option {{ old('country_citizenship') == 'Romania' ? 'selected' : '' }} value="Romania">Romania</option>
												<option {{ old('country_citizenship') == 'Russian Federation' ? 'selected' : '' }}
													value="Russian Federation">Russian Federation</option>
												<option {{ old('country_citizenship') == 'Rwanda' ? 'selected' : '' }} value="Rwanda">Rwanda</option>
												<option {{ old('country_citizenship') == 'Saint Barthélemy' ? 'selected' : '' }} value="Saint Barthélemy">
													Saint Barthélemy</option>
												<option {{ old('country_citizenship') == 'Saint Helena Ascension and Tristan da Cunha' ? 'selected' : '' }}
													value="Saint Helena Ascension and Tristan da Cunha">Saint Helena, Ascension and Tristan da
													Cunha</option>
												<option {{ old('country_citizenship') == 'Saint Kitts and Nevis' ? 'selected' : '' }}
													value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
												<option {{ old('country_citizenship') == 'Saint Lucia' ? 'selected' : '' }} value="Saint Lucia">Saint Lucia
												</option>
												<option {{ old('country_citizenship') == 'Saint Martin ' ? 'selected' : '' }}
													value="Saint Martin (French part)">Saint Martin (French part)</option>
												<option {{ old('country_citizenship') == 'Saint Pierre and Miquelon' ? 'selected' : '' }}
													value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
												<option {{ old('country_citizenship') == 'Saint Vincent and the Grenadines' ? 'selected' : '' }}
													value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
												<option {{ old('country_citizenship') == 'Samoa' ? 'selected' : '' }} value="Samoa">Samoa</option>
												<option {{ old('country_citizenship') == 'San Marino' ? 'selected' : '' }} value="San Marino">San Marino
												</option>
												<option {{ old('country_citizenship') == 'Sao Tome and Principe' ? 'selected' : '' }}
													value="Sao Tome and Principe">Sao Tome and Principe</option>
												<option {{ old('country_citizenship') == 'Saudi Arabia' ? 'selected' : '' }} value="Saudi Arabia">Saudi
													Arabia</option>
												<option {{ old('country_citizenship') == 'Senegal' ? 'selected' : '' }} value="Senegal">Senegal</option>
												<option {{ old('country_citizenship') == 'Serbia' ? 'selected' : '' }} value="Serbia">Serbia</option>
												<option {{ old('country_citizenship') == 'Seychelles' ? 'selected' : '' }} value="Seychelles">Seychelles
												</option>
												<option {{ old('country_citizenship') == 'Sierra Leone' ? 'selected' : '' }} value="Sierra Leone">Sierra
													Leone</option>
												<option {{ old('country_citizenship') == 'Singapore' ? 'selected' : '' }} value="Singapore">Singapore
												</option>
												<option {{ old('country_citizenship') == 'Sint Maarten ' ? 'selected' : '' }}
													value="Sint Maarten (Dutch part)">Sint Maarten (Dutch part)</option>
												<option {{ old('country_citizenship') == 'Slovakia' ? 'selected' : '' }} value="Slovakia">Slovakia</option>
												<option {{ old('country_citizenship') == 'Slovenia' ? 'selected' : '' }} value="Slovenia">Slovenia</option>
												<option {{ old('country_citizenship') == 'Solomon Islands' ? 'selected' : '' }} value="Solomon Islands">
													Solomon Islands</option>
												<option {{ old('country_citizenship') == 'Somalia' ? 'selected' : '' }} value="Somalia">Somalia</option>
												<option {{ old('country_citizenship') == 'South Africa' ? 'selected' : '' }} value="South Africa">South
													Africa</option>
												<option {{ old('country_citizenship') == 'South Georgia and the South Sandwich Islands' ? 'selected' : '' }}
													value="South Georgia and the South Sandwich Islands">South Georgia and the South Sandwich
													Islands</option>
												<option {{ old('country_citizenship') == 'South Sudan' ? 'selected' : '' }} value="South Sudan">South Sudan
												</option>
												<option {{ old('country_citizenship') == 'Spain' ? 'selected' : '' }} value="Spain">Spain</option>
												<option {{ old('country_citizenship') == 'Sri Lanka' ? 'selected' : '' }} value="Sri Lanka">Sri Lanka
												</option>
												<option {{ old('country_citizenship') == 'Sudan' ? 'selected' : '' }} value="Sudan">Sudan</option>
												<option {{ old('country_citizenship') == 'Suriname' ? 'selected' : '' }} value="Suriname">Suriname</option>
												<option {{ old('country_citizenship') == 'Svalbard and Jan Mayen' ? 'selected' : '' }}
													value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
												<option {{ old('country_citizenship') == 'Swaziland' ? 'selected' : '' }} value="Swaziland">Swaziland
												</option>
												<option {{ old('country_citizenship') == 'Sweden' ? 'selected' : '' }} value="Sweden">Sweden</option>
												<option {{ old('country_citizenship') == 'Switzerland' ? 'selected' : '' }} value="Switzerland">Switzerland
												</option>
												<option {{ old('country_citizenship') == 'Syrian Arab Republic' ? 'selected' : '' }}
													value="Syrian Arab Republic">Syrian Arab Republic</option>
												<option {{ old('country_citizenship') == 'Taiwan Province of China' ? 'selected' : '' }}
													value="Taiwan Province of China">Taiwan, Province of China</option>
												<option {{ old('country_citizenship') == 'Tajikistan' ? 'selected' : '' }} value="Tajikistan">Tajikistan
												</option>
												<option {{ old('country_citizenship') == 'Tanzania United Republic of' ? 'selected' : '' }}
													value="Tanzania United Republic of">Tanzania, United Republic of</option>
												<option {{ old('country_citizenship') == 'Thailand' ? 'selected' : '' }} value="Thailand">Thailand</option>
												<option {{ old('country_citizenship') == 'Timor' ? 'selected' : '' }} value="Timor-Leste">Timor-Leste
												</option>
												<option {{ old('country_citizenship') == 'Togo' ? 'selected' : '' }} value="Togo">Togo</option>
												<option {{ old('country_citizenship') == 'Tokelau' ? 'selected' : '' }} value="Tokelau">Tokelau</option>
												<option {{ old('country_citizenship') == 'Tonga' ? 'selected' : '' }} value="Tonga">Tonga</option>
												<option {{ old('country_citizenship') == 'Trinidad and Tobago' ? 'selected' : '' }}
													value="Trinidad and Tobago">Trinidad and Tobago</option>
												<option {{ old('country_citizenship') == 'Tunisia' ? 'selected' : '' }} value="Tunisia">Tunisia</option>
												<option {{ old('country_citizenship') == 'Turkey' ? 'selected' : '' }} value="Turkey">Turkey</option>
												<option {{ old('country_citizenship') == 'Turkmenistan' ? 'selected' : '' }} value="Turkmenistan">
													Turkmenistan</option>
												<option {{ old('country_citizenship') == 'Turks and Caicos Islands' ? 'selected' : '' }}
													value="Turks and Caicos Islands">Turks and Caicos Islands</option>
												<option {{ old('country_citizenship') == 'Tuvalu' ? 'selected' : '' }} value="Tuvalu">Tuvalu</option>
												<option {{ old('country_citizenship') == 'Uganda' ? 'selected' : '' }} value="Uganda">Uganda</option>
												<option {{ old('country_citizenship') == 'Ukraine' ? 'selected' : '' }} value="Ukraine">Ukraine</option>
												<option {{ old('country_citizenship') == 'United Arab Emirates' ? 'selected' : '' }}
													value="United Arab Emirates">United Arab Emirates</option>
												<option {{ old('country_citizenship') == 'United Kingdom' ? 'selected' : '' }} value="United Kingdom">United
													Kingdom</option>
												<option {{ old('country_citizenship') == 'United States' ? 'selected' : '' }} value="United States">United
													States</option>
												<option {{ old('country_citizenship') == 'United States Minor Outlying Islands' ? 'selected' : '' }}
													value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
												<option {{ old('country_citizenship') == 'Uruguay' ? 'selected' : '' }} value="Uruguay">Uruguay</option>
												<option {{ old('country_citizenship') == 'Uzbekistan' ? 'selected' : '' }} value="Uzbekistan">Uzbekistan
												</option>
												<option {{ old('country_citizenship') == 'Vanuatu' ? 'selected' : '' }} value="Vanuatu">Vanuatu</option>
												<option {{ old('country_citizenship') == 'Venezuela Bolivarian Republic of' ? 'selected' : '' }}
													value="Venezuela Bolivarian Republic of">Venezuela, Bolivarian Republic of</option>
												<option {{ old('country_citizenship') == 'Viet Nam' ? 'selected' : '' }} value="Viet Nam">Viet Nam</option>
												<option {{ old('country_citizenship') == 'Virgin Islands British' ? 'selected' : '' }}
													value="Virgin Islands British">Virgin Islands, British</option>
												<option {{ old('country_citizenship') == 'Virgin Islands U' ? 'selected' : '' }} value="Virgin Islands U.S.">
													Virgin Islands, U.S.</option>
												<option {{ old('country_citizenship') == 'Wallis and Futuna' ? 'selected' : '' }} value="Wallis and Futuna">
													Wallis and Futuna</option>
												<option {{ old('country_citizenship') == 'Western Sahara' ? 'selected' : '' }} value="Western Sahara">Western
													Sahara</option>
												<option {{ old('country_citizenship') == 'Yemen' ? 'selected' : '' }} value="Yemen">Yemen</option>
												<option {{ old('country_citizenship') == 'Zambia' ? 'selected' : '' }} value="Zambia">Zambia</option>
												<option {{ old('country_citizenship') == 'Zimbabwe' ? 'selected' : '' }} value="Zimbabwe">Zimbabwe</option>
											</select>
										</div>
										<div class="form-group citizen_input_fields_div mb-3">
											<label>COUNTRY OF RESIDENCE</label>
											{{-- <select class="form-control country_residence_select" name="country_residence">
												<option value="" disabled selected>SELECT COUNTRY OF RESIDENCE</option>
												<option value="country_residence" {{old('country_residence') == 'country_residence' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_residence" {{old('country_residence') == 'country_residence' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_residence" {{old('country_residence') == 'country_residence' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_residence" {{old('country_residence') == 'country_residence' ? 'selected' : ''}}>dhsaj</option>
												<option value="country_residence" {{old('country_residence') == 'country_residence' ? 'selected' : ''}}>dhsaj</option>
											</select> --}}
											<select class="form-control country_residence_select" name="country_residence">
												<option value="" disabled selected>SELECT COUNTRY OF RESIDENCE</option>
												<option {{ old('country_residence') == 'Afghanistan' ? 'selected' : '' }} value="Afghanistan">Afghanistan
												</option>
												<option {{ old('country_residence') == 'Åland Islands' ? 'selected' : '' }} value="Åland Islands">Åland
													Islands</option>
												<option {{ old('country_residence') == 'Albania' ? 'selected' : '' }} value="Albania">Albania</option>
												<option {{ old('country_residence') == 'Algeria' ? 'selected' : '' }} value="Algeria">Algeria</option>
												<option {{ old('country_residence') == 'American Samoa' ? 'selected' : '' }} value="American Samoa">American
													Samoa</option>
												<option {{ old('country_residence') == 'Andorra' ? 'selected' : '' }} value="Andorra">Andorra</option>
												<option {{ old('country_residence') == 'Angola' ? 'selected' : '' }} value="Angola">Angola</option>
												<option {{ old('country_residence') == 'Anguilla' ? 'selected' : '' }} value="Anguilla">Anguilla</option>
												<option {{ old('country_residence') == 'Antarctica' ? 'selected' : '' }} value="Antarctica">Antarctica
												</option>
												<option {{ old('country_residence') == 'Antigua and Barbuda' ? 'selected' : '' }}
													value="Antigua and Barbuda">Antigua and Barbuda</option>
												<option {{ old('country_residence') == 'Argentina' ? 'selected' : '' }} value="Argentina">Argentina</option>
												<option {{ old('country_residence') == 'Armenia' ? 'selected' : '' }} value="Armenia">Armenia</option>
												<option {{ old('country_residence') == 'Aruba' ? 'selected' : '' }} value="Aruba">Aruba</option>
												<option {{ old('country_residence') == 'Australia' ? 'selected' : '' }} value="Australia">Australia</option>
												<option {{ old('country_residence') == 'Austria' ? 'selected' : '' }} value="Austria">Austria</option>
												<option {{ old('country_residence') == 'Azerbaijan' ? 'selected' : '' }} value="Azerbaijan">Azerbaijan
												</option>
												<option {{ old('country_residence') == 'Bahamas' ? 'selected' : '' }} value="Bahamas">Bahamas</option>
												<option {{ old('country_residence') == 'Bahrain' ? 'selected' : '' }} value="Bahrain">Bahrain</option>
												<option {{ old('country_residence') == 'Bangladesh' ? 'selected' : '' }} value="Bangladesh">Bangladesh
												</option>
												<option {{ old('country_residence') == 'Barbados' ? 'selected' : '' }} value="Barbados">Barbados</option>
												<option {{ old('country_residence') == 'Belarus' ? 'selected' : '' }} value="Belarus">Belarus</option>
												<option {{ old('country_residence') == 'Belgium' ? 'selected' : '' }} value="Belgium">Belgium</option>
												<option {{ old('country_residence') == 'Belize' ? 'selected' : '' }} value="Belize">Belize</option>
												<option {{ old('country_residence') == 'Benin' ? 'selected' : '' }} value="Benin">Benin</option>
												<option {{ old('country_residence') == 'Bermuda' ? 'selected' : '' }} value="Bermuda">Bermuda</option>
												<option {{ old('country_residence') == 'Bhutan' ? 'selected' : '' }} value="Bhutan">Bhutan</option>
												<option {{ old('country_residence') == 'Bolivia Plurinational State of' ? 'selected' : '' }}
													value="Bolivia Plurinational State of">Bolivia, Plurinational State of</option>
												<option {{ old('country_residence') == 'Bonaire Sint Eustatius and Saba' ? 'selected' : '' }}
													value="Bonaire Sint Eustatius and Saba">Bonaire, Sint Eustatius and Saba</option>
												<option {{ old('country_residence') == 'Bosnia and Herzegovina' ? 'selected' : '' }}
													value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
												<option {{ old('country_residence') == 'Botswana' ? 'selected' : '' }} value="Botswana">Botswana</option>
												<option {{ old('country_residence') == 'Bouvet Island' ? 'selected' : '' }} value="Bouvet Island">Bouvet
													Island</option>
												<option {{ old('country_residence') == 'Brazil' ? 'selected' : '' }} value="Brazil">Brazil</option>
												<option {{ old('country_residence') == 'British Indian Ocean Territory' ? 'selected' : '' }}
													value="British Indian Ocean Territory">British Indian Ocean Territory</option>
												<option {{ old('country_residence') == 'Brunei Darussalam' ? 'selected' : '' }} value="Brunei Darussalam">
													Brunei Darussalam</option>
												<option {{ old('country_residence') == 'Bulgaria' ? 'selected' : '' }} value="Bulgaria">Bulgaria</option>
												<option {{ old('country_residence') == 'Burkina Faso' ? 'selected' : '' }} value="Burkina Faso">Burkina Faso
												</option>
												<option {{ old('country_residence') == 'Burundi' ? 'selected' : '' }} value="Burundi">Burundi</option>
												<option {{ old('country_residence') == 'Cambodia' ? 'selected' : '' }} value="Cambodia">Cambodia</option>
												<option {{ old('country_residence') == 'Cameroon' ? 'selected' : '' }} value="Cameroon">Cameroon</option>
												<option {{ old('country_residence') == 'Canada' ? 'selected' : '' }} value="Canada">Canada</option>
												<option {{ old('country_residence') == 'Cape Verde' ? 'selected' : '' }} value="Cape Verde">Cape Verde
												</option>
												<option {{ old('country_residence') == 'Cayman Islands' ? 'selected' : '' }} value="Cayman Islands">Cayman
													Islands</option>
												<option {{ old('country_residence') == 'Central African Republic' ? 'selected' : '' }}
													value="Central African Republic">Central African Republic</option>
												<option {{ old('country_residence') == 'Chad' ? 'selected' : '' }} value="Chad">Chad</option>
												<option {{ old('country_residence') == 'Chile' ? 'selected' : '' }} value="Chile">Chile</option>
												<option {{ old('country_residence') == 'China' ? 'selected' : '' }} value="China">China</option>
												<option {{ old('country_residence') == 'Christmas Island' ? 'selected' : '' }} value="Christmas Island">
													Christmas Island</option>
												<option {{ old('country_residence') == 'Cocos ' ? 'selected' : '' }} value="Cocos (Keeling) Islands">Cocos
													(Keeling) Islands</option>
												<option {{ old('country_residence') == 'Colombia' ? 'selected' : '' }} value="Colombia">Colombia</option>
												<option {{ old('country_residence') == 'Comoros' ? 'selected' : '' }} value="Comoros">Comoros</option>
												<option {{ old('country_residence') == 'Congo' ? 'selected' : '' }} value="Congo">Congo</option>
												<option {{ old('country_residence') == 'Congo the Democratic Republic of the' ? 'selected' : '' }}
													value="Congo the Democratic Republic of the">Congo, the Democratic Republic of the</option>
												<option {{ old('country_residence') == 'Cook Islands' ? 'selected' : '' }} value="Cook Islands">Cook Islands
												</option>
												<option {{ old('country_residence') == 'Costa Rica' ? 'selected' : '' }} value="Costa Rica">Costa Rica
												</option>
												<option {{ old('country_residence') == 'Côte d' ? 'selected' : '' }} value="Côte d'Ivoire">Côte d'Ivoire
												</option>
												<option {{ old('country_residence') == 'Croatia' ? 'selected' : '' }} value="Croatia">Croatia</option>
												<option {{ old('country_residence') == 'Croatia' ? 'selected' : '' }} value="Croatia">Cuba</option>
												<option {{ old('country_residence') == 'Curaçao' ? 'selected' : '' }} value="Curaçao">Curaçao</option>
												<option {{ old('country_residence') == 'Cyprus' ? 'selected' : '' }} value="Cyprus">Cyprus</option>
												<option {{ old('country_residence') == 'Czech Republic' ? 'selected' : '' }} value="Czech Republic">Czech
													Republic</option>
												<option {{ old('country_residence') == 'Denmark' ? 'selected' : '' }} value="Denmark">Denmark</option>
												<option {{ old('country_residence') == 'Djibouti' ? 'selected' : '' }} value="Djibouti">Djibouti</option>
												<option {{ old('country_residence') == 'Dominica' ? 'selected' : '' }} value="Dominica">Dominica</option>
												<option {{ old('country_residence') == 'Dominican Republic' ? 'selected' : '' }} value="Dominican Republic">
													Dominican Republic</option>
												<option {{ old('country_residence') == 'Ecuador' ? 'selected' : '' }} value="Ecuador">Ecuador</option>
												<option {{ old('country_residence') == 'Egypt' ? 'selected' : '' }} value="Egypt">Egypt</option>
												<option {{ old('country_residence') == 'El Salvador' ? 'selected' : '' }} value="El Salvador">El Salvador
												</option>
												<option {{ old('country_residence') == 'Equatorial Guinea' ? 'selected' : '' }} value="Equatorial Guinea">
													Equatorial Guinea</option>
												<option {{ old('country_residence') == 'Eritrea' ? 'selected' : '' }} value="Eritrea">Eritrea</option>
												<option {{ old('country_residence') == 'Estonia' ? 'selected' : '' }} value="Estonia">Estonia</option>
												<option {{ old('country_residence') == 'Ethiopia' ? 'selected' : '' }} value="Ethiopia">Ethiopia</option>
												<option {{ old('country_residence') == 'Falkland' ? 'selected' : '' }} value="Falkland">Falkland Islands
													(Malvinas)</option>
												<option {{ old('country_residence') == 'Faroe' ? 'selected' : '' }} value="Faroe">Faroe Islands</option>
												<option {{ old('country_residence') == 'Fiji' ? 'selected' : '' }} value="Fiji">Fiji</option>
												<option {{ old('country_residence') == 'Finland' ? 'selected' : '' }} value="Finland">Finland</option>
												<option {{ old('country_residence') == 'France' ? 'selected' : '' }} value="France">France</option>
												<option {{ old('country_residence') == 'French' ? 'selected' : '' }} value="French">French Guiana</option>
												<option {{ old('country_residence') == 'French' ? 'selected' : '' }} value="French">French Polynesia
												</option>
												<option {{ old('country_residence') == 'French' ? 'selected' : '' }} value="French">French Southern
													Territories</option>
												<option {{ old('country_residence') == 'Gabon' ? 'selected' : '' }} value="Gabon">Gabon</option>
												<option {{ old('country_residence') == 'Gambia' ? 'selected' : '' }} value="Gambia">Gambia</option>
												<option {{ old('country_residence') == 'Georgia' ? 'selected' : '' }} value="Georgia">Georgia</option>
												<option {{ old('country_residence') == 'Germany' ? 'selected' : '' }} value="Germany">Germany</option>
												<option {{ old('country_residence') == 'Ghana' ? 'selected' : '' }} value="Ghana">Ghana</option>
												<option {{ old('country_residence') == 'Gibraltar' ? 'selected' : '' }} value="Gibraltar">Gibraltar</option>
												<option {{ old('country_residence') == 'Greece' ? 'selected' : '' }} value="Greece">Greece</option>
												<option {{ old('country_residence') == 'Greenland' ? 'selected' : '' }} value="Greenland">Greenland</option>
												<option {{ old('country_residence') == 'Grenada' ? 'selected' : '' }} value="Grenada">Grenada</option>
												<option {{ old('country_residence') == 'Guadeloupe' ? 'selected' : '' }} value="Guadeloupe">Guadeloupe
												</option>
												<option {{ old('country_residence') == 'Guam' ? 'selected' : '' }} value="Guam">Guam</option>
												<option {{ old('country_residence') == 'Guatemala' ? 'selected' : '' }} value="Guatemala">Guatemala
												</option>
												<option {{ old('country_residence') == 'Guernsey' ? 'selected' : '' }} value="Guernsey">Guernsey</option>
												<option {{ old('country_residence') == 'Guinea' ? 'selected' : '' }} value="Guinea">Guinea</option>
												<option {{ old('country_residence') == 'Guinea' ? 'selected' : '' }} value="Guinea">Guinea-Bissau</option>
												<option {{ old('country_residence') == 'Guyana' ? 'selected' : '' }} value="Guyana">Guyana</option>
												<option {{ old('country_residence') == 'Haiti' ? 'selected' : '' }} value="Haiti">Haiti</option>
												<option {{ old('country_residence') == 'Heard Island and McDonald Islands' ? 'selected' : '' }}
													value="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
												<option {{ old('country_residence') == 'Holy See ' ? 'selected' : '' }}
													value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
												<option {{ old('country_residence') == 'Honduras' ? 'selected' : '' }} value="Honduras">Honduras</option>
												<option {{ old('country_residence') == 'Hong' ? 'selected' : '' }} value="Hong">Hong Kong</option>
												<option {{ old('country_residence') == 'Hungary' ? 'selected' : '' }} value="Hungary">Hungary</option>
												<option {{ old('country_residence') == 'Iceland' ? 'selected' : '' }} value="Iceland">Iceland</option>
												<option {{ old('country_residence') == 'India' ? 'selected' : '' }} value="India">India</option>
												<option {{ old('country_residence') == 'Indonesia' ? 'selected' : '' }} value="Indonesia">Indonesia
												</option>
												<option {{ old('country_residence') == 'Iran Islamic Republic ofIran' ? 'selected' : '' }}
													value="Iran Islamic Republic ofIran">Iran, Islamic Republic of</option>
												<option {{ old('country_residence') == 'Iraq' ? 'selected' : '' }} value="Iraq">Iraq</option>
												<option {{ old('country_residence') == 'Ireland' ? 'selected' : '' }} value="Ireland">Ireland</option>
												<option {{ old('country_residence') == 'Isle' ? 'selected' : '' }} value="Isle">Isle of Man</option>
												<option {{ old('country_residence') == 'Israel' ? 'selected' : '' }} value="Israel">Israel</option>
												<option {{ old('country_residence') == 'Italy' ? 'selected' : '' }} value="Italy">Italy</option>
												<option {{ old('country_residence') == 'Jamaica' ? 'selected' : '' }} value="Jamaica">Jamaica</option>
												<option {{ old('country_residence') == 'Japan' ? 'selected' : '' }} value="Japan">Japan</option>
												<option {{ old('country_residence') == 'Jersey' ? 'selected' : '' }} value="Jersey">Jersey</option>
												<option {{ old('country_residence') == 'Jordan' ? 'selected' : '' }} value="Jordan">Jordan</option>
												<option {{ old('country_residence') == 'Kazakhstan' ? 'selected' : '' }} value="Kazakhstan">Kazakhstan
												</option>
												<option {{ old('country_residence') == 'Kenya' ? 'selected' : '' }} value="Kenya">Kenya</option>
												<option {{ old('country_residence') == 'Kiribati' ? 'selected' : '' }} value="Kiribati">Kiribati</option>
												<option {{ old('country_residence') == 'Korea Democratic People' ? 'selected' : '' }}
													value="Korea Democratic People's Republic of">Korea, Democratic People's Republic of</option>
												<option {{ old('country_residence') == 'Korea Republic of' ? 'selected' : '' }} value="Korea Republic of">
													Korea, Republic of</option>
												<option {{ old('country_residence') == 'Kuwait' ? 'selected' : '' }} value="Kuwait">Kuwait</option>
												<option {{ old('country_residence') == 'Kyrgyzstan' ? 'selected' : '' }} value="Kyrgyzstan">Kyrgyzstan
												</option>
												<option {{ old('country_residence') == 'Lao People' ? 'selected' : '' }}
													value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
												<option {{ old('country_residence') == 'Latvia' ? 'selected' : '' }} value="Latvia">Latvia</option>
												<option {{ old('country_residence') == 'Lebanon' ? 'selected' : '' }} value="Lebanon">Lebanon</option>
												<option {{ old('country_residence') == 'Lesotho' ? 'selected' : '' }} value="Lesotho">Lesotho</option>
												<option {{ old('country_residence') == 'Liberia' ? 'selected' : '' }} value="Liberia">Liberia</option>
												<option {{ old('country_residence') == 'Libya' ? 'selected' : '' }} value="Libya">Libya</option>
												<option {{ old('country_residence') == 'Liechtenstein' ? 'selected' : '' }} value="Liechtenstein">
													Liechtenstein</option>
												<option {{ old('country_residence') == 'Lithuania' ? 'selected' : '' }} value="Lithuania">Lithuania
												</option>
												<option {{ old('country_residence') == 'Luxembourg' ? 'selected' : '' }} value="Luxembourg">Luxembourg
												</option>
												<option {{ old('country_residence') == 'Macao' ? 'selected' : '' }} value="Macao">Macao</option>
												<option {{ old('country_residence') == 'Macedonia the former Yugoslav Republic of' ? 'selected' : '' }}
													value="Macedonia the former Yugoslav Republic of">Macedonia, the former Yugoslav Republic of
												</option>
												<option {{ old('country_residence') == 'Madagascar' ? 'selected' : '' }} value="Madagascar">Madagascar
												</option>
												<option {{ old('country_residence') == 'Malawi' ? 'selected' : '' }} value="Malawi">Malawi</option>
												<option {{ old('country_residence') == 'Malaysia' ? 'selected' : '' }} value="Malaysia">Malaysia</option>
												<option {{ old('country_residence') == 'Maldives' ? 'selected' : '' }} value="Maldives">Maldives</option>
												<option {{ old('country_residence') == 'Mali' ? 'selected' : '' }} value="Mali">Mali</option>
												<option {{ old('country_residence') == 'Malta' ? 'selected' : '' }} value="Malta">Malta</option>
												<option {{ old('country_residence') == 'Marshall Islands' ? 'selected' : '' }} value="Marshall Islands">
													Marshall Islands</option>
												<option {{ old('country_residence') == 'Martinique' ? 'selected' : '' }} value="Martinique">Martinique
												</option>
												<option {{ old('country_residence') == 'Mauritania' ? 'selected' : '' }} value="Mauritania">Mauritania
												</option>
												<option {{ old('country_residence') == 'Mauritius' ? 'selected' : '' }} value="Mauritius">Mauritius
												</option>
												<option {{ old('country_residence') == 'Mayotte' ? 'selected' : '' }} value="Mayotte">Mayotte</option>
												<option {{ old('country_residence') == 'Mexico' ? 'selected' : '' }} value="Mexico">Mexico</option>
												<option {{ old('country_residence') == 'Micronesia Federated States of' ? 'selected' : '' }}
													value="Micronesia Federated States of">Micronesia, Federated States of</option>
												<option {{ old('country_residence') == 'Moldova Republic of' ? 'selected' : '' }}
													value="Moldova Republic of">Moldova, Republic of</option>
												<option {{ old('country_residence') == 'Monaco' ? 'selected' : '' }} value="Monaco">Monaco</option>
												<option {{ old('country_residence') == 'Mongolia' ? 'selected' : '' }} value="Mongolia">Mongolia</option>
												<option {{ old('country_residence') == 'Montenegro' ? 'selected' : '' }} value="Montenegro">Montenegro
												</option>
												<option {{ old('country_residence') == 'Montserrat' ? 'selected' : '' }} value="Montserrat">Montserrat
												</option>
												<option {{ old('country_residence') == 'Morocco' ? 'selected' : '' }} value="Morocco">Morocco</option>
												<option {{ old('country_residence') == 'Mozambique' ? 'selected' : '' }} value="Mozambique">Mozambique
												</option>
												<option {{ old('country_residence') == 'Myanmar' ? 'selected' : '' }} value="Myanmar">Myanmar</option>
												<option {{ old('country_residence') == 'Namibia' ? 'selected' : '' }} value="Namibia">Namibia</option>
												<option {{ old('country_residence') == 'Nauru' ? 'selected' : '' }} value="Nauru">Nauru</option>
												<option {{ old('country_residence') == 'Nepal' ? 'selected' : '' }} value="Nepal">Nepal</option>
												<option {{ old('country_residence') == 'Netherlands' ? 'selected' : '' }} value="Netherlands">Netherlands
												</option>
												<option {{ old('country_residence') == 'New Caledonia' ? 'selected' : '' }} value="New Caledonia">New
													Caledonia</option>
												<option {{ old('country_residence') == 'New Zealand' ? 'selected' : '' }} value="New Zealand">New Zealand
												</option>
												<option {{ old('country_residence') == 'Nicaragua' ? 'selected' : '' }} value="Nicaragua">Nicaragua
												</option>
												<option {{ old('country_residence') == 'Niger' ? 'selected' : '' }} value="Niger">Niger</option>
												<option {{ old('country_residence') == 'Nigeria' ? 'selected' : '' }} value="Nigeria">Nigeria</option>
												<option {{ old('country_residence') == 'Niue' ? 'selected' : '' }} value="Niue">Niue</option>
												<option {{ old('country_residence') == 'Norfolk Island' ? 'selected' : '' }} value="Norfolk Island">Norfolk
													Island</option>
												<option {{ old('country_residence') == 'Northern Mariana Islands' ? 'selected' : '' }}
													value="Northern Mariana Islands">Northern Mariana Islands</option>
												<option {{ old('country_residence') == 'Norway' ? 'selected' : '' }} value="Norway">Norway</option>
												<option {{ old('country_residence') == 'Oman' ? 'selected' : '' }} value="Oman">Oman</option>
												<option {{ old('country_residence') == 'Pakistan' ? 'selected' : '' }} value="Pakistan">Pakistan</option>
												<option {{ old('country_residence') == 'Palau' ? 'selected' : '' }} value="Palau">Palau</option>
												<option {{ old('country_residence') == 'Palestinian Territory Occupied' ? 'selected' : '' }}
													value="Palestinian Territory Occupied">Palestinian Territory, Occupied</option>
												<option {{ old('country_residence') == 'Panama' ? 'selected' : '' }} value="Panama">Panama</option>
												<option {{ old('country_residence') == 'Papua New Guinea' ? 'selected' : '' }} value="Papua New Guinea">
													Papua New Guinea</option>
												<option {{ old('country_residence') == 'Paraguay' ? 'selected' : '' }} value="Paraguay">Paraguay</option>
												<option {{ old('country_residence') == 'Peru' ? 'selected' : '' }} value="Peru">Peru</option>
												<option {{ old('country_residence') == 'Philippines' ? 'selected' : '' }} value="Philippines">Philippines
												</option>
												<option {{ old('country_residence') == 'Pitcairn' ? 'selected' : '' }} value="Pitcairn">Pitcairn</option>
												<option {{ old('country_residence') == 'Poland' ? 'selected' : '' }} value="Poland">Poland</option>
												<option {{ old('country_residence') == 'Portugal' ? 'selected' : '' }} value="Portugal">Portugal</option>
												<option {{ old('country_residence') == 'Puerto' ? 'selected' : '' }} value="Puerto">Puerto Rico</option>
												<option {{ old('country_residence') == 'Qatar' ? 'selected' : '' }} value="Qatar">Qatar</option>
												<option {{ old('country_residence') == 'Réunion' ? 'selected' : '' }} value="Réunion">Réunion</option>
												<option {{ old('country_residence') == 'Romania' ? 'selected' : '' }} value="Romania">Romania</option>
												<option {{ old('country_residence') == 'Russian Federation' ? 'selected' : '' }}
													value="Russian Federation">Russian Federation</option>
												<option {{ old('country_residence') == 'Rwanda' ? 'selected' : '' }} value="Rwanda">Rwanda</option>
												<option {{ old('country_residence') == 'Saint Barthélemy' ? 'selected' : '' }} value="Saint Barthélemy">
													Saint Barthélemy</option>
												<option {{ old('country_residence') == 'Saint Helena Ascension and Tristan da Cunha' ? 'selected' : '' }}
													value="Saint Helena Ascension and Tristan da Cunha">Saint Helena, Ascension and Tristan da
													Cunha</option>
												<option {{ old('country_residence') == 'Saint Kitts and Nevis' ? 'selected' : '' }}
													value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
												<option {{ old('country_residence') == 'Saint Lucia' ? 'selected' : '' }} value="Saint Lucia">Saint Lucia
												</option>
												<option {{ old('country_residence') == 'Saint Martin ' ? 'selected' : '' }}
													value="Saint Martin (French part)">Saint Martin (French part)</option>
												<option {{ old('country_residence') == 'Saint Pierre and Miquelon' ? 'selected' : '' }}
													value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
												<option {{ old('country_residence') == 'Saint Vincent and the Grenadines' ? 'selected' : '' }}
													value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
												<option {{ old('country_residence') == 'Samoa' ? 'selected' : '' }} value="Samoa">Samoa</option>
												<option {{ old('country_residence') == 'San Marino' ? 'selected' : '' }} value="San Marino">San Marino
												</option>
												<option {{ old('country_residence') == 'Sao Tome and Principe' ? 'selected' : '' }}
													value="Sao Tome and Principe">Sao Tome and Principe</option>
												<option {{ old('country_residence') == 'Saudi Arabia' ? 'selected' : '' }} value="Saudi Arabia">Saudi
													Arabia</option>
												<option {{ old('country_residence') == 'Senegal' ? 'selected' : '' }} value="Senegal">Senegal</option>
												<option {{ old('country_residence') == 'Serbia' ? 'selected' : '' }} value="Serbia">Serbia</option>
												<option {{ old('country_residence') == 'Seychelles' ? 'selected' : '' }} value="Seychelles">Seychelles
												</option>
												<option {{ old('country_residence') == 'Sierra Leone' ? 'selected' : '' }} value="Sierra Leone">Sierra
													Leone</option>
												<option {{ old('country_residence') == 'Singapore' ? 'selected' : '' }} value="Singapore">Singapore
												</option>
												<option {{ old('country_residence') == 'Sint Maarten ' ? 'selected' : '' }}
													value="Sint Maarten (Dutch part)">Sint Maarten (Dutch part)</option>
												<option {{ old('country_residence') == 'Slovakia' ? 'selected' : '' }} value="Slovakia">Slovakia</option>
												<option {{ old('country_residence') == 'Slovenia' ? 'selected' : '' }} value="Slovenia">Slovenia</option>
												<option {{ old('country_residence') == 'Solomon Islands' ? 'selected' : '' }} value="Solomon Islands">
													Solomon Islands</option>
												<option {{ old('country_residence') == 'Somalia' ? 'selected' : '' }} value="Somalia">Somalia</option>
												<option {{ old('country_residence') == 'South Africa' ? 'selected' : '' }} value="South Africa">South
													Africa</option>
												<option {{ old('country_residence') == 'South Georgia and the South Sandwich Islands' ? 'selected' : '' }}
													value="South Georgia and the South Sandwich Islands">South Georgia and the South Sandwich
													Islands</option>
												<option {{ old('country_residence') == 'South Sudan' ? 'selected' : '' }} value="South Sudan">South Sudan
												</option>
												<option {{ old('country_residence') == 'Spain' ? 'selected' : '' }} value="Spain">Spain</option>
												<option {{ old('country_residence') == 'Sri Lanka' ? 'selected' : '' }} value="Sri Lanka">Sri Lanka
												</option>
												<option {{ old('country_residence') == 'Sudan' ? 'selected' : '' }} value="Sudan">Sudan</option>
												<option {{ old('country_residence') == 'Suriname' ? 'selected' : '' }} value="Suriname">Suriname</option>
												<option {{ old('country_residence') == 'Svalbard and Jan Mayen' ? 'selected' : '' }}
													value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
												<option {{ old('country_residence') == 'Swaziland' ? 'selected' : '' }} value="Swaziland">Swaziland
												</option>
												<option {{ old('country_residence') == 'Sweden' ? 'selected' : '' }} value="Sweden">Sweden</option>
												<option {{ old('country_residence') == 'Switzerland' ? 'selected' : '' }} value="Switzerland">Switzerland
												</option>
												<option {{ old('country_residence') == 'Syrian Arab Republic' ? 'selected' : '' }}
													value="Syrian Arab Republic">Syrian Arab Republic</option>
												<option {{ old('country_residence') == 'Taiwan Province of China' ? 'selected' : '' }}
													value="Taiwan Province of China">Taiwan, Province of China</option>
												<option {{ old('country_residence') == 'Tajikistan' ? 'selected' : '' }} value="Tajikistan">Tajikistan
												</option>
												<option {{ old('country_residence') == 'Tanzania United Republic of' ? 'selected' : '' }}
													value="Tanzania United Republic of">Tanzania, United Republic of</option>
												<option {{ old('country_residence') == 'Thailand' ? 'selected' : '' }} value="Thailand">Thailand</option>
												<option {{ old('country_residence') == 'Timor' ? 'selected' : '' }} value="Timor-Leste">Timor-Leste
												</option>
												<option {{ old('country_residence') == 'Togo' ? 'selected' : '' }} value="Togo">Togo</option>
												<option {{ old('country_residence') == 'Tokelau' ? 'selected' : '' }} value="Tokelau">Tokelau</option>
												<option {{ old('country_residence') == 'Tonga' ? 'selected' : '' }} value="Tonga">Tonga</option>
												<option {{ old('country_residence') == 'Trinidad and Tobago' ? 'selected' : '' }}
													value="Trinidad and Tobago">Trinidad and Tobago</option>
												<option {{ old('country_residence') == 'Tunisia' ? 'selected' : '' }} value="Tunisia">Tunisia</option>
												<option {{ old('country_residence') == 'Turkey' ? 'selected' : '' }} value="Turkey">Turkey</option>
												<option {{ old('country_residence') == 'Turkmenistan' ? 'selected' : '' }} value="Turkmenistan">
													Turkmenistan</option>
												<option {{ old('country_residence') == 'Turks and Caicos Islands' ? 'selected' : '' }}
													value="Turks and Caicos Islands">Turks and Caicos Islands</option>
												<option {{ old('country_residence') == 'Tuvalu' ? 'selected' : '' }} value="Tuvalu">Tuvalu</option>
												<option {{ old('country_residence') == 'Uganda' ? 'selected' : '' }} value="Uganda">Uganda</option>
												<option {{ old('country_residence') == 'Ukraine' ? 'selected' : '' }} value="Ukraine">Ukraine</option>
												<option {{ old('country_residence') == 'United Arab Emirates' ? 'selected' : '' }}
													value="United Arab Emirates">United Arab Emirates</option>
												<option {{ old('country_residence') == 'United Kingdom' ? 'selected' : '' }} value="United Kingdom">United
													Kingdom</option>
												<option {{ old('country_residence') == 'United States' ? 'selected' : '' }} value="United States">United
													States</option>
												<option {{ old('country_residence') == 'United States Minor Outlying Islands' ? 'selected' : '' }}
													value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
												<option {{ old('country_residence') == 'Uruguay' ? 'selected' : '' }} value="Uruguay">Uruguay</option>
												<option {{ old('country_residence') == 'Uzbekistan' ? 'selected' : '' }} value="Uzbekistan">Uzbekistan
												</option>
												<option {{ old('country_residence') == 'Vanuatu' ? 'selected' : '' }} value="Vanuatu">Vanuatu</option>
												<option {{ old('country_residence') == 'Venezuela Bolivarian Republic of' ? 'selected' : '' }}
													value="Venezuela Bolivarian Republic of">Venezuela, Bolivarian Republic of</option>
												<option {{ old('country_residence') == 'Viet Nam' ? 'selected' : '' }} value="Viet Nam">Viet Nam</option>
												<option {{ old('country_residence') == 'Virgin Islands British' ? 'selected' : '' }}
													value="Virgin Islands British">Virgin Islands, British</option>
												<option {{ old('country_residence') == 'Virgin Islands U' ? 'selected' : '' }} value="Virgin Islands U.S.">
													Virgin Islands, U.S.</option>
												<option {{ old('country_residence') == 'Wallis and Futuna' ? 'selected' : '' }} value="Wallis and Futuna">
													Wallis and Futuna</option>
												<option {{ old('country_residence') == 'Western Sahara' ? 'selected' : '' }} value="Western Sahara">Western
													Sahara</option>
												<option {{ old('country_residence') == 'Yemen' ? 'selected' : '' }} value="Yemen">Yemen</option>
												<option {{ old('country_residence') == 'Zambia' ? 'selected' : '' }} value="Zambia">Zambia</option>
												<option {{ old('country_residence') == 'Zimbabwe' ? 'selected' : '' }} value="Zimbabwe">Zimbabwe</option>
											</select>
										</div>
									</div>

								</div>
								<div class="buttons mt-3">
									<!-- <button id="13" class="back_cs btn btn-sm btn-outline-warning">Back</button> -->
									<button type="button" id="11"
										class="next_cs btn btn-sm btn-outline-secondary float-end country_select_btn">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-12 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div" style="opacity: 1;">
									<hr class="hr_black">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_14_div steps">
								<div class="heading">
									<p>
										<i>Let’s finish getting your account set up.</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>What type of account would you like to open?</h1>
								</div>
								<div class="input_field account_type">
									<div>
										<div class="d-flex">
											<label class="d-flex align-items-center">
												<input class="form-check-input custom_radio" type="radio" name="account_type"
												{{old('account_type') == 'Individual account' ? 'checked' : ''}}
												value="Individual account"
													checked>
												<span>
													Individual account
												</span>
											</label>
										</div>
										<div class="d-flex">
											<label class="d-flex align-items-center">
												<input class="form-check-input custom_radio" type="radio" name="account_type"
												{{old('account_type') == 'Other account type' ? 'checked' : ''}}
												value="Other account type">
												<span>
													Other account type
												</span>
											</label>
										</div>
									</div>
								</div>
								<div class="buttons mt-3">
									<!-- <button id="14" class="back_cs btn btn-sm btn-outline-warning">Back</button> -->
									<button type="button" id="12"
										class="next_cs btn btn-sm btn-outline-secondary float-end done">Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-13 step" style="display: none">
							<!-- ... other HTML code ... -->
							<div class="input_field contant_info">
								<div class="form-group mt-3">
									<label>ADDRESS LINE 1</label>
									<input type="text" class="form-control contant_input_field" name="address_line_one" value="{{old('address_line_one')}}"" id="addressLine1">
									<label class="label" style="font-size: 12px;font-weight: 500;">This should be the
										address used
										for tax purposes</label>
								</div>
								{{-- <div class="form-group mt-3">
									<label>ADDRESS LINE 2</label>
									<input type="text" class="form-control contant_input_field" name="address_line_two" value="{{old('address_line_two')}}"" id="addressLine2">
								</div> --}}
								<div class="d-flex justify-content-between">
									<div class="form-group mt-3 city_input_field_div">
										<label>CITY</label>
										<input type="text" name="city" value="{{old('city')}}" class="form-control contant_input_field city_input_field"
											id="city">
									</div>
									<div class="form-group mt-3 state_select_div">
										<label>STATE</label>
										<select class="form-control contant_input_field state_select"
											id="state" name="state">
											<option value="" selected disabled>SELECT STATE</option>
											<option {{old('state') == 'Alabama' ? 'selected' : ''}} value="Alabama">Alabama</option>
											<option {{old('state') == 'Alaska' ? 'selected' : ''}} value="Alaska">Alaska</option>
											<option {{old('state') == 'Arizona' ? 'selected' : ''}} value="Arizona">Arizona</option>
											<option {{old('state') == 'Arkansas' ? 'selected' : ''}} value="Arkansas">Arkansas</option>
											<option {{old('state') == 'California' ? 'selected' : ''}} value="California">California</option>
											<option {{old('state') == 'Colorado' ? 'selected' : ''}} value="Colorado">Colorado</option>
											<option {{old('state') == 'Connecticut' ? 'selected' : ''}} value="Connecticut">Connecticut</option>
											<option {{old('state') == 'Delaware' ? 'selected' : ''}} value="Delaware">Delaware</option>
											<option {{old('state') == 'Florida' ? 'selected' : ''}} value="Florida">Florida</option>
											<option {{old('state') == 'Georgia' ? 'selected' : ''}} value="Georgia">Georgia</option>
											<option {{old('state') == 'Hawaii' ? 'selected' : ''}} value="Hawaii">Hawaii</option>
											<option {{old('state') == 'Idaho' ? 'selected' : ''}} value="Idaho">Idaho</option>
											<option {{old('state') == 'Illinois' ? 'selected' : ''}} value="Illinois">Illinois</option>
											<option {{old('state') == 'Indiana' ? 'selected' : ''}} value="Indiana">Indiana</option>
											<option {{old('state') == 'Iowa' ? 'selected' : ''}} value="Iowa">Iowa</option>
											<option {{old('state') == 'Kansas' ? 'selected' : ''}} value="Kansas">Kansas</option>
											<option {{old('state') == 'Kentucky' ? 'selected' : ''}} value="Kentucky">Kentucky</option>
											<option {{old('state') == 'Louisiana' ? 'selected' : ''}} value="Louisiana">Louisiana</option>
											<option {{old('state') == 'Maine' ? 'selected' : ''}} value="Maine">Maine</option>
											<option {{old('state') == 'Maryland' ? 'selected' : ''}} value="Maryland">Maryland</option>
											<option {{old('state') == 'Massachusetts' ? 'selected' : ''}} value="Massachusetts">Massachusetts</option>
											<option {{old('state') == 'Michigan' ? 'selected' : ''}} value="Michigan">Michigan</option>
											<option {{old('state') == 'Minnesota' ? 'selected' : ''}} value="Minnesota">Minnesota</option>
											<option {{old('state') == 'Mississippi' ? 'selected' : ''}} value="Mississippi">Mississippi</option>
											<option {{old('state') == 'Missouri' ? 'selected' : ''}} value="Missouri">Missouri</option>
											<option {{old('state') == 'Montana' ? 'selected' : ''}} value="Montana">Montana</option>
											<option {{old('state') == 'Nebraska' ? 'selected' : ''}} value="Nebraska">Nebraska</option>
											<option {{old('state') == 'Nevada' ? 'selected' : ''}} value="Nevada">Nevada</option>
											<option {{old('state') == 'New_Hampshire' ? 'selected' : ''}} value="New_Hampshire">New Hampshire</option>
											<option {{old('state') == 'New_Jersey' ? 'selected' : ''}} value="New_Jersey">New Jersey</option>
											<option {{old('state') == 'New_Mexico' ? 'selected' : ''}} value="New_Mexico">New Mexico</option>
											<option {{old('state') == 'New_York' ? 'selected' : ''}} value="New_York">New York</option>
											<option {{old('state') == 'North_Carolina' ? 'selected' : ''}} value="North_Carolina">North Carolina</option>
											<option {{old('state') == 'North_Dakota' ? 'selected' : ''}} value="North_Dakota">North Dakota</option>
											<option {{old('state') == 'Ohio' ? 'selected' : ''}} value="Ohio">Ohio</option>
											<option {{old('state') == 'Oklahoma' ? 'selected' : ''}} value="Oklahoma">Oklahoma</option>
											<option {{old('state') == 'Oregon' ? 'selected' : ''}} value="Oregon">Oregon</option>
											<option {{old('state') == 'Pennsylvania' ? 'selected' : ''}} value="Pennsylvania">Pennsylvania</option>
											<option {{old('state') == 'Rhode_Island' ? 'selected' : ''}} value="Rhode_Island">Rhode Island</option>
											<option {{old('state') == 'South_Carolina' ? 'selected' : ''}} value="South_Carolina">South Carolina</option>
											<option {{old('state') == 'South_Dakota' ? 'selected' : ''}} value="South_Dakota">South Dakota</option>
											<option {{old('state') == 'Tennessee' ? 'selected' : ''}} value="Tennessee">Tennessee</option>
											<option {{old('state') == 'Texas' ? 'selected' : ''}} value="Texas">Texas</option>
											<option {{old('state') == 'Utah' ? 'selected' : ''}} value="Utah">Utah</option>
											<option {{old('state') == 'Vermont' ? 'selected' : ''}} value="Vermont">Vermont</option>
											<option {{old('state') == 'Virginia' ? 'selected' : ''}} value="Virginia">Virginia</option>
											<option {{old('state') == 'Washington' ? 'selected' : ''}} value="Washington">Washington</option>
											<option {{old('state') == 'West_Virginia' ? 'selected' : ''}} value="West_Virginia">West Virginia</option>
											<option {{old('state') == 'Wisconsin' ? 'selected' : ''}} value="Wisconsin">Wisconsin</option>
											<option {{old('state') == 'Wyoming' ? 'selected' : ''}} value="Wyoming">Wyoming</option>
										</select>
									</div>
								</div>
								<div class="form-group mt-3 zip_code_field_div">
									<label>ZIP CODE</label>
									<input type="number" class="form-control contant_input_field zip_code_field"
										id="zipCode" name="zip_code" value="{{old('zip_code')}}">
								</div>
								<div class="form-group mt-3">
									<label>PHONE NUMBER (MOBILE PREFERRED)</label>
									<input type="tel" placeholder="(___) ___-____"
										class="form-control contant_input_field phone_number_field" maxlength="14"
										id="phoneNumber" name="phone_number" value="{{old('phone_number')}}">
									<p class="phone_error" style="color:red"></p>
								</div>
							</div>
							<div class="buttons mt-3">
								<button type="button" id="13" class="next_cs btn btn-sm btn-outline-secondary  float-end"
									disabled>Continue</button>
							</div>
						</div>
						<div class="card-body p-14 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_14_div steps">
								<div class="heading">
									<p>
										<i>Thanks, Bid!</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>We just need a few more details.</h1>
								</div>
								<div>
									<h3 style="font-family: 'Font-Awesome';">
										Tax Reporting Information
									</h3>
									<label class="label" style="font-weight: 500;">
										This information is required by the IRS for tax reporting purposes.
									</label>
								</div>
								<div class="input_field contant_info">
									<div class="form-group mt-3">
										<label>SOCIAL SECURITY NUMBER</label>
										<input type="tel" class="form-control security_input_field ssn_input_number"
											placeholder="___-__-____" maxlength="11" name="ssn" value="{{old('ssn')}}">
										<p style="color: red;" class="error_security"></p>
									</div>
									<div class="ssn_msg mt-3 mb-4">
										<div class="d-flex align-items-top">
											<div class="icon">
												<i class="fa fa-lock"></i>
											</div>
											<div class="text">
												<h4>Why do we need your SSN?</h4>
												<p>Federal law requires us to collect this for tax reporting purposes.
													Your data is encrypted and protected with bank-grade security.</p>
											</div>
										</div>
									</div>
									<div class="form-group mt-3">
										<label>DATE OF BIRTH</label>
										<input type="tel" class="form-control ssn_input_birth date_input_field"
											placeholder="MM/DD/YYYY" maxlength="10" name="date_birth" value="{{old('date_birth')}}">
										<p style="color: red;" class="date-error-message"></p>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="14" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="14" class="next_cs btn btn-sm btn-outline-secondary float-end ssn_btn"
										disabled>Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-15 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_14_div steps">
								<div class="heading_main">
									<h1>How much would you like to invest?</h1>
								</div>
								<div class="input_field contant_info">
									<div class="form-group mt-3">
										<label>ENTER AN AMOUNT</label>
										<div class="d-flex">
											<i class="fa fa-dollar amount_icon"></i>
											<input type="tel" class="form-control amount_field"
												placeholder="Enter an amount..." name="amount_invest" value="{{old('amount_invest')}}">
										</div>
										<p style="color: red;" class="error_amount"></p>
									</div>
									<div class="ssn_msg mt-3 mb-4">
										<div class="d-flex align-items-top">
											<div class="icon">
												<i class="fa fa-lock"></i>
											</div>
											<div class="text">
												<h4>How do redemptions work at EquityX?</h4>
												<p>You can request to redeem (withdraw) from our Flagship funds at any
													time without penalty. Requests are then processed quarterly - in
													January, April, July, and October.
												</p>
												<button type="button" class="learn_more_btn" data-bs-toggle="modal"
													data-bs-target="#exampleModal1">
													Learn More
												</button>
											</div>
										</div>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="15" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button type="button" id="15"
										class="next_cs btn btn-sm btn-outline-secondary amount_btn float-end"
										disabled>Continue</button>
								</div>
							</div>
						</div>
						<div class="card-body p-16 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_14_div steps">
								<div class="heading">
									<p>
										<i>INVESTMENT SETUP</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>Make a recurring investment</h1>
								</div>
								<div>
									<label class="label" style="font-weight: 500;">
										You can change or cancel this at any time.
									</label>
								</div>
								<div class="input_field">
									<label>FREQUENCY</label>
									<div class="d-flex mt-2">
										<div>
											<button type="button" class="invs_setup_btn once_month_btn">Once a month</button>
										</div>
										<div>
											<button type="button" class="invs_setup_btn twice_month_btn">Twice a month</button>
										</div>
										<div>
											<button type="button" class="invs_setup_btn weekly_btn">Weekly</button>
										</div>
										<div>
											<button type="button" class="invs_setup_btn weekly_other_btn">Every other week</button>
										</div>
									</div>
									<div class="form-group once_month_div mt-3">
										<label>INVESTMENT DAYS</label>
										<select name="investment_days" class="form-control">
											@for ($day = 1; $day <= 28; $day++)
												@php
													$suffix = ($day == 1) ? 'st' : (($day == 2) ? 'nd' : (($day == 3) ? 'rd' : 'th'));
													$formattedDay = $day . $suffix;
												@endphp
												<option value="{{ $formattedDay }}" {{ old('investment_days') == $formattedDay ? 'selected' : '' }}>{{ $formattedDay }}</option>
											@endfor
										</select>
									</div>

									<div class="form-group twice_month_div mt-3" style="display: none;">
										<label>INVESTMENT DAYS</label>
										<select name="investment_days" class="form-control">
											@for ($day = 1; $day <= 14; $day++)
												@php
													$dayOfMonth = $day . 'th';
													$pairedDay = ($day + 14) . 'th';
												@endphp
												<option value="{{ $dayOfMonth }} & {{ $pairedDay }}" {{ old('investment_days') == ($dayOfMonth . ' & ' . $pairedDay) ? 'selected' : '' }}>
													{{ $dayOfMonth }} & {{ $pairedDay }}
												</option>
											@endfor
										</select>
									</div>

									{{-- <div class="form-group weekly_div mt-3" style="display: none;">
										<label class="mt-3 mb-1">DAY OF WEEK</label>
										<select name="day_week" class="form-control">
											<option value="Monday">Monday</option>
											<option value="Tuesday">Tuesday</option>
											<option value="Wednesday">Wednesday</option>
											<option value="Thursday">Thursday</option>
											<option value="Friday">Friday</option>
										</select>
										<label class="mt-3 mb-1">START DATE</label>
										<select name="" class="form-control">
											<option value="">START DATE</option>
										</select>
									</div> --}}
									<div class="form-group weekly_other_div mt-3"  style="display: none">
										<label class="mt-3 mb-1">DAY OF WEEK</label>
										<select name="day_week" id="day_week" class="form-control">
											<option value="Monday">Monday</option>
											<option value="Tuesday">Tuesday</option>
											<option value="Wednesday">Wednesday</option>
											<option value="Thursday">Thursday</option>
											<option value="Friday">Friday</option>
										</select>
										<label class="mt-3 mb-1">START DATE</label>
										<select name="start_date_week" id="start_date" class="form-control">
											<option value="">Select a day first</option>
										</select>
									</div>
									</div>
									<div class="d-flex mt-5">
										<div>
											<button type="button" class="invs_setup_btn" id="btn25">$25</button>
										</div>
										<div>
											<button type="button" class="invs_setup_btn" id="btn50">$50</button>
										</div>
										<div>
											<button type="button" class="invs_setup_btn" id="btn100">$100</button>
										</div>
										<div>
											<button type="button" class="invs_setup_btn" id="btn250">$250</button>
										</div>
									</div>
									<div class="d-flex mt-3">
										<i class="fa fa-dollar amount_icon"></i>
										<input type="tel" class="form-control amount_field" placeholder="Other amount"
											id="customAmount" name="other_amount">
									</div>
									<p style="color: red;" class="error_amount" id="amountError"></p>
								</div>
								<div class="buttons mt-3">
									<button id="16" type="button" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									<button id="16" type="button"
										class="next_cs btn btn-sm btn-outline-secondary float-end">Continue</button>
									<button id="16" type="button"
										class="next_cs btn btn-sm btn-outline-secondary float-end skip">I'll do it later</button>
								</div>
							</div>
						</div>
						<div class="card-body p-17 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_14_div steps">
								<div class="heading">
									<p>
										<i>INVESTMENT SETUP</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>Please choose a source of funds.</h1>
								</div>
								<div class="input_field">
									<div>
										<label class="d-flex">
											<input checked style="margin-right: 5px;" type="radio" name="x"
												class="form-check-input custom_radio">
											<span>
												<p style="font-weight: 500;margin:0px;">Link a bank account</p>
												<label class="label" style="font-weight: 500; font-size: 10px;">Use your
													online banking credentials to securely connect a bank
													account.</label>
											</span>
										</label>
										<div class="banks_list_main_div">
											<div class="d-flex justify-content-between mb-3">
												<label style="width:32%;">
													<input type="radio" id="17" class="next_cs" name="bank_name" value="JPMorgan Chase & Co." style="display:none;">
													<div class="bank">
														{{-- <i class="fa fa-bank"></i> --}}
														<img src="{{asset('frontend/images/JPMorgan-Chase-&-Co..jpg')}}" alt="">
													</div>
												</label>
												<label style="width:32%;">
													<input type="radio" id="17" class="next_cs" name="bank_name" value="Bank of America" style="display:none;">
													<div class="bank">
														{{-- <i class="fa fa-bank"></i> --}}
														<img src="{{asset('frontend/images/Bank-of-America.jpg')}}" alt="">
													</div>
												</label>
												<label style="width:32%;">
													<input type="radio" id="17" class="next_cs" name="bank_name" value="Wells Fargo & Co." style="display:none;">
													<div class="bank">
														{{-- <i class="fa fa-bank"></i> --}}
														<img src="{{asset('frontend/images/Wells-Fargo-&-Co..jpg')}}" alt="">
													</div>
												</label>
											</div>
											<div class="d-flex justify-content-between mb-3">
												<label style="width:32%;">
													<input type="radio" id="17" class="next_cs" name="bank_name" value="Citibank (Citigroup)" style="display:none;">
													<div class="bank">
														{{-- <i class="fa fa-bank"></i> --}}
														<img src="{{asset('frontend/images/Citibank-(Citigroup).jpg')}}" alt="">

													</div>
												</label>
												<label style="width:32%;">
													<input type="radio" id="17" class="next_cs" name="bank_name" value="Goldman Sachs Group, Inc." style="display:none;">
													<div class="bank">
														{{-- <i class="fa fa-bank"></i> --}}
														<img src="{{asset('frontend/images/Goldman-Sachs-Group,-Inc..jpg')}}" alt="">

													</div>
												</label>
												<label style="width:32%;">
													<input type="radio" id="17" class="next_cs" name="bank_name" value="Morgan Stanley" style="display:none;">
													<div class="bank">
														{{-- <i class="fa fa-bank"></i> --}}
														<img src="{{asset('frontend/images/Morgan Stanley.jpg')}}" alt="">

													</div>
												</label>
											</div>
										</div>
										{{-- <label class="d-flex">
											<input style="margin-right: 5px;" type="radio" name="x"
												class="form-check-input custom_radio">
											<span>
												<p style="font-weight: 500;margin:0px;">Enter a bank account manually
												</p>
												<label class="label" style="font-weight: 500; font-size: 10px;">Manually
													enter your bank’s routing and account numbers.</label>
											</span>
										</label> --}}
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="17" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									{{-- <button type="button" id="17"
										class="next_cs btn btn-sm btn-outline-secondary amount_btn float-end"
										disabled>Continue</button> --}}
										
										{{-- <button type="submit" class="btn btn-primary float-end">Submit</button> --}}
								</div>
							</div>
						</div>
						
						<div class="card-body p-18 step" style="display: none">
							<div class="pg_bar_main_div mb-5 d-flex justify-content-between">
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">BASIC INFO</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">ACCOUNT DETAILS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black" style="opacity: 1;">
									<label class="label">FUNDING</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">AGREEMENTS</label>
								</div>
								<div class="pg_bar_div">
									<hr class="hr_black">
									<label class="label">REVIEW & FINISH</label>
								</div>
							</div>
							<div class="step_14_div steps">
								<div class="heading">
									<p>
										<i>INVESTMENT SETUP</i>
									</p>
								</div>
								<div class="heading_main">
									<h1>Enter Your Bank Account Details</h1>
								</div>
								<div class="input_field">
									<div>
										{{-- <div class="banks_list_main_div">
											<div class="d-flex justify-content-between mb-3">
												<div class="bank next_cs" id="17">
													<i class="fa fa-bank"></i>
												</div>
												<div class="bank next_cs" id="17">
													<i class="fa fa-bank"></i>
												</div>
												<div class="bank next_cs" id="17">
													<i class="fa fa-bank"></i>
												</div>
											</div>
										</div> --}}
										<div class="col-lg-12">
											<div class="row">
												<div class="col-lg-4">
													<div class="form-group">
														<label for="">Account Number</label>
														<input type="number" class="form-control account_number" name="account_number" value="{{old('account_number')}}">
													</div>
												</div>
												
												<div class="col-lg-4">
													<div class="form-group">
														<label for="">Bank Code</label>
														<input type="number" class="form-control bank_code" name="bank_code" value="{{old('bank_code')}}">
													</div>
												</div>
												<div class="col-lg-4">
													<div class="form-group">
														<label for="">Select Account Type</label>
														<select name="account_type" class="form-control account_type">
															<option value="savings" {{ old('account_type') == 'savings' ? 'selected' : '' }}>Savings</option>
															<option value="checking" {{ old('account_type') == 'checking' ? 'selected' : '' }}>Checking</option>
														</select>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="buttons mt-3">
									<button type="button" id="18" class="back_cs btn btn-sm btn-outline-warning">Back</button>
									{{-- <button type="button" id="17"
										class="next_cs btn btn-sm btn-outline-secondary amount_btn float-end"
										disabled>Continue</button> --}}
										
										<button type="submit" disabled class="btn btn-primary float-end not_done submit_btn">Submit</button>
								</div>
							</div>
						</div>
						<div class="card-footer">
							<!-- <button class="action back btn btn-sm btn-outline-warning" style="display: none">Back</button> -->
							<!-- <button class="action next btn btn-sm btn-outline-secondary float-end">Continue</button> -->
							<!-- <button class="action submit btn btn-sm btn-outline-secondary float-end" style="display: none">Submit</button> -->
						</div>
						</form>
					</div>
				</div>
			</div>
		</article>
	</main>

	<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Redemptions at EquityX</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<p>
						While EquityX investments are intended to be long-term (5+ years), we recognize life is
						unpredictable and investors may want to withdraw their investments early.
					</p>
					<p>
						Private market investments typically offer no liquidity or ability to sell, but <b>our Flagship
							funds process redemption requests on a quarterly basis</b>(4x per year in January, April,
						July, and October), and
						<b>you can request redemption at any time.</b>
					</p>
					<p>
						Furthermore, our Flagship Funds do not charge any penalty or fee to redeem early. For more
						information on our smaller, more advanced offerings, please see any fund's offering circular.
					</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary done" data-bs-dismiss="modal">Got it</button>
					<!-- <button type="button" class="btn btn-primary">Yes, exit</button> -->
				</div>
			</div>
		</div>
	</div>
	@endsection
	@section('js')
	<script>
		window.onload = () => {
			checkAccountInputs();
			if (emailInput.value != null){
				continueBtnEmail.classList.remove('not_done');
				continueBtnEmail.classList.add('done');
				continueBtnEmail.removeAttribute('disabled');
			}
			if (passwordInput.value != ''){
				continueBtnPassword.classList.remove('not_done');
				continueBtnPassword.classList.add('done');
				continueBtnPassword.removeAttribute('disabled');
			}
			if (addressLine1.value != '' && city.value != '' && zipCode.value != '' && phoneNumber.value != '') {
				continueButton.removeAttribute('disabled');
				continueButton.classList.remove('not_done');
				continueButton.classList.add('done');
			}
			if (firstNameField.value != '' && lastNameField.value != '') {
				namesBtn.removeAttribute('disabled');
				namesBtn.classList.remove('not_done');
				namesBtn.classList.add('done');
			}
			if (countryResidenceSelect.selected == true && countryCitizenSelect.selected == true) {
				countrySelectBtn.removeAttribute('disabled');
				countrySelectBtn.classList.remove('not_done');
				countrySelectBtn.classList.add('done');
			}
			if (amountField.value != '') {
				amountBtn.removeAttribute('disabled');
				amountBtn.classList.remove('not_done');
				amountBtn.classList.add('done');
			}
		}
	</script>
	<script>
		const emailInput = document.querySelector('.email_input');
		const errorDiv = document.querySelector('.email_error');
		const continueBtnEmail = document.querySelector('.next_email');
		function validateEmail(email) {
			const pattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
			return pattern.test(email);
		}
		emailInput.onkeyup = () => {
			const email = emailInput.value.trim();
			if (!email) {
				errorDiv.textContent = 'Please enter an email address.';
				emailInput.style.borderColor = 'red';
				continueBtnEmail.setAttribute('disabled', true);
				if (continueBtnEmail.classList.contains('done')) {
					continueBtnEmail.classList.remove('done');
				}
				continueBtnEmail.classList.add('not_done');
			} else if (!validateEmail(email)) {
				errorDiv.textContent = 'Please enter a valid email address.';
				emailInput.style.borderColor = 'red';
				continueBtnEmail.setAttribute('disabled', true);
				if (continueBtnEmail.classList.contains('done')) {
					continueBtnEmail.classList.remove('done');
				}
				continueBtnEmail.classList.add('not_done');
			} else {
				errorDiv.textContent = '';
				emailInput.style.borderColor = 'black';
					
					continueBtnEmail.removeAttribute('disabled');
				if (continueBtnEmail.classList.contains('not_done')) {
					continueBtnEmail.classList.remove('not_done');
				}
				continueBtnEmail.classList.add('done');
			}
		}
		const passwordInput = document.querySelector('.password_input');
		const continueBtnPassword = document.querySelector('.next_password');
		const passwordErrorDiv = document.querySelector('.password_error');
		// Function to validate the password
		function validatePassword(password) {
			// Check password length
			if (password.length < 8) {
				return false;
			}
			if (!/[a-zA-Z]/.test(password)) {
				return false;
			}
			// Check for at least one digit (number)
			if (!/\d/.test(password)) {
				return false;
			}
			return true;
		}
		passwordInput.onkeyup = () => {
			const password = passwordInput.value;
			if (!password) {
				passwordErrorDiv.textContent = 'Password is requirded!';
				continueBtnPassword.setAttribute('disabled', true);
				if (continueBtnPassword.classList.contains('done')) {
					continueBtnPassword.classList.remove('done');
				}
				continueBtnPassword.classList.add('not_done');
			} else if (!validatePassword(password)) {
				passwordErrorDiv.textContent = 'Password must be at least 8 characters long and contain at least one letter and one number.';
				continueBtnPassword.setAttribute('disabled', true);
				if (continueBtnPassword.classList.contains('done')) {
					continueBtnPassword.classList.remove('done');
				}
				continueBtnPassword.classList.add('not_done');
			} else {
				passwordErrorDiv.textContent = '';
				continueBtnPassword.removeAttribute('disabled');
				if (continueBtnPassword.classList.contains('not_done')) {
					continueBtnPassword.classList.remove('not_done');
				}
				continueBtnPassword.classList.add('done');
			}
		}
		
		// const otherInput = document.querySelector('.other_input');
		// const otherError = document.querySelector('.other_error');
		const continueBtnBlog = document.querySelector('.next_blog');
		// otherInput.onkeyup = () => {
		// 	const inputValue = otherInput.value.trim();
		// 	if (!inputValue) {
		// 		otherError.style.display = 'block';
		// 		continueBtnBlog.setAttribute('disabled', 'true');
		// 		if (continueBtnBlog.classList.contains('done')) {
		// 			continueBtnBlog.classList.remove('done');
		// 		}
		// 		continueBtnBlog.classList.add('not_done');
		// 	} else {
		// 		otherError.style.display = 'none';
		// 		continueBtnBlog.removeAttribute('disabled');
		// 		if (continueBtnBlog.classList.contains('not_done')) {
		// 			continueBtnBlog.classList.remove('not_done');
		// 		}
		// 		continueBtnBlog.classList.add('done');
		// 	}
		// }
		// const radioOther = document.querySelector('.radio_other');
		const radios = document.querySelectorAll('.radio');
		// const otherDiv = document.querySelector('.for_other');
		// radioOther.onchange = () => {
		// 	if (radioOther.checked == true) {
		// 		otherDiv.style.display = 'block';
		// 	}
		// }
		radios.forEach(function (radio) {
			radio.onclick = () => {
				// if (otherDiv.style.display == 'block') {
				// 	otherDiv.style.display = 'none';
				// }
				continueBtnBlog.removeAttribute('disabled');
				if (continueBtnBlog.classList.contains('not_done')) {
					continueBtnBlog.classList.remove('not_done');
				}
				continueBtnBlog.classList.add('done');
			}
			window.onload = () => {
				if (radio.checked == true){
					continueBtnBlog.classList.remove('not_done');
					continueBtnBlog.classList.add('done');
					continueBtnBlog.removeAttribute('disabled');
				}
			}
			
		// }
		})
		
		const radioInvestor = document.querySelectorAll('.radio_investor');
		const radioInvestorBtn = document.querySelector('.next_investor');
		radioInvestor.forEach(function (singleRadioInvestor) {
			singleRadioInvestor.onclick = () => {
				radioInvestorBtn.removeAttribute('disabled');
				if (radioInvestorBtn.classList.contains('not_done')) {
					radioInvestorBtn.classList.remove('not_done');
				}
				radioInvestorBtn.classList.add('done');
			}
			window.onload = () => {
				if (singleRadioInvestor.checked == true){
					radioInvestorBtn.classList.remove('not_done');
					radioInvestorBtn.classList.add('done');
					radioInvestorBtn.removeAttribute('disabled');
				}
			}
		})
		const radioInvestorYear = document.querySelectorAll('.radio_investor_year');
		const radioInvestorBtnYear = document.querySelector('.next_investor_year');
		radioInvestorYear.forEach(function (singleRadioInvestorYear) {
			singleRadioInvestorYear.onclick = () => {
				radioInvestorBtnYear.removeAttribute('disabled');
				if (radioInvestorBtnYear.classList.contains('not_done')) {
					radioInvestorBtnYear.classList.remove('not_done');
				}
				radioInvestorBtnYear.classList.add('done');
			}
			window.onload = () => {
				if (singleRadioInvestorYear.checked == true){
					radioInvestorBtnYear.classList.remove('not_done');
					radioInvestorBtnYear.classList.add('done');
					radioInvestorBtnYear.removeAttribute('disabled');
				}
			}
		})
		const radioInvestorYearTime = document.querySelectorAll('.radio_investor_year_time');
		const radioInvestorBtnYearTime = document.querySelector('.next_investor_year_time');
		const radioInvestorMsg = document.querySelector('.year_msg');
		radioInvestorYearTime.forEach(function (singleRadioInvestorYearTime) {
			singleRadioInvestorYearTime.onclick = () => {
				radioInvestorBtnYearTime.removeAttribute('disabled');
				if (radioInvestorBtnYearTime.classList.contains('not_done')) {
					radioInvestorBtnYearTime.classList.remove('not_done');
				}
				radioInvestorBtnYearTime.classList.add('done');
				if (singleRadioInvestorYearTime.classList.contains('radio_investor_year_time_msg')) {
					radioInvestorMsg.style.display = 'block';
				} else {
					radioInvestorMsg.style.display = 'none';
				}
			}
			window.onload = () => {
				if (singleRadioInvestorYearTime.checked == true){
					radioInvestorBtnYearTime.classList.remove('not_done');
					radioInvestorBtnYearTime.classList.add('done');
					radioInvestorBtnYearTime.removeAttribute('disabled');
				}
			}
		})


	</script>
	<script>
		const backBtns = document.querySelectorAll('.back_cs');
		backBtns.forEach(function (btnBack) {
			btnBack.onclick = () => {
				var btnBackId = parseFloat(btnBack.id);
				var x = btnBackId - 1;
				var showDiv = ".p-" + x;
				var hideDiv = ".p-" + btnBackId;
				document.querySelector(hideDiv).style.display = 'none';
				document.querySelector(showDiv).style.display = 'block';
			}
		});
		const nextBtns = document.querySelectorAll('.next_cs');
		nextBtns.forEach(function (btnNext) {
			btnNext.onclick = () => {
				var btnNextId = parseFloat(btnNext.id);
				var y = btnNextId + 1;
				var showDiv = ".p-" + y;
				var hideDiv = ".p-" + btnNextId;
				document.querySelector(hideDiv).style.display = 'none';
				document.querySelector(showDiv).style.display = 'block';
			}
		});
		const phoneNumberField = document.querySelector(".phone_number_field");
		const errorMessage = document.querySelector('.phone_error')
		phoneNumberField.addEventListener("input", function (e) {
			const input = e.target;
			const value = input.value.replace(/\D/g, ''); // Remove non-digits

			if (value.length <= 10) {
				// Format the phone number as (XXX) XXX-XXXX
				const formattedValue = formatPhoneNumber(value);
				input.value = formattedValue;
			}
		});
		phoneNumberField.addEventListener("keyup", function (e) {
			const input = e.target;
			if (input.value === "") {
				errorMessage.textContent = 'Phone number cannot be empty';
			} else {
				errorMessage.textContent = '';
			}
		});
		function formatPhoneNumber(value) {
			const cleaned = ('' + value).replace(/\D/g, '');
			const match = cleaned.match(/^(\d{3})(\d{0,3})(\d{0,4})$/);

			if (match) {
				let formattedValue = '(' + match[1];
				if (match[2]) formattedValue += ') ' + match[2];
				if (match[3]) formattedValue += '-' + match[3];
				return formattedValue;
			}

			return value;
		}
		const securityInput = document.querySelector(".security_input_field");
		const securityErrorMsg = document.querySelector(".error_security");

		securityInput.addEventListener("input", function (e) {
			const input = e.target;
			const value = input.value.replace(/\D/g, ''); // Remove non-digits

			if (value.length <= 11) {
				// Format the security input as ___-__-____
				const formattedValue = formatSecurityInput(value);
				input.value = formattedValue;
				securityErrorMsg.textContent = '';
			} else {
				// Truncate input to 11 characters
				input.value = value.slice(0, 11);
			}
		});

		securityInput.addEventListener("keyup", function (e) {
			const input = e.target;
			if (input.value === "") {
				securityErrorMsg.textContent = 'Security code cannot be empty';
			} else {
				securityErrorMsg.textContent = '';
			}
		});

		function formatSecurityInput(value) {
			const cleaned = ('' + value).replace(/\D/g, '');
			const match = cleaned.match(/^(\d{0,3})(\d{0,2})(\d{0,4})$/);

			if (match) {
				let formattedValue = '';
				if (match[1]) formattedValue += match[1] + '-';
				if (match[2]) formattedValue += match[2] + '-';
				if (match[3]) formattedValue += match[3];
				return formattedValue;
			}

			return value;
		}


		const dateInputField = document.querySelector(".date_input_field");
		const dateErrorMessage = document.querySelector(".date-error-message");

		dateInputField.addEventListener("input", function (e) {
			const input = e.target;
			const inputValue = input.value.replace(/\D/g, ''); // Remove non-digits

			if (inputValue.length <= 10) {
				// Format the date input as MM/DD/YYYY
				const formattedValue = formatDateInput(inputValue);
				input.value = formattedValue;
				dateErrorMessage.textContent = '';
			} else {
				// Truncate input to 10 characters
				input.value = inputValue.slice(0, 10);
			}
		});

		dateInputField.addEventListener("keyup", function (e) {
			const input = e.target;
			if (input.value === "") {
				dateErrorMessage.textContent = 'Date cannot be empty';
			} else {
				// Validate the date format
				if (!isValidDateFormat(input.value)) {
					dateErrorMessage.textContent = 'Invalid date format (MM/DD/YYYY)';
				} else {
					dateErrorMessage.textContent = '';
				}
			}
		});

		function formatDateInput(inputValue) {
			const cleaned = ('' + inputValue).replace(/\D/g, '');
			const match = cleaned.match(/^(\d{0,2})(\d{0,2})(\d{0,4})$/);

			if (match) {
				let formattedValue = '';
				if (match[1]) formattedValue += match[1] + '/';
				if (match[2]) formattedValue += match[2] + '/';
				if (match[3]) formattedValue += match[3];
				return formattedValue;
			}

			return inputValue;
		}

		function isValidDateFormat(dateString) {
			const pattern = /^(\d{2})\/(\d{2})\/(\d{4})$/;
			return pattern.test(dateString);
		}


		const ssnNumberInput = document.querySelector('.ssn_input_number');
		const ssnBirthInput = document.querySelector('.ssn_input_birth');
		const ssnBtn = document.querySelector('.ssn_btn');

		ssnBirthInput.onkeyup = () => {
			if (ssnBirthInput.value.length < 10 || ssnNumberInput.value.length < 9) {
				ssnBtn.setAttribute('disabled', true);
				ssnBtn.classList.add('not_done');
			} else {
				ssnBtn.removeAttribute('disabled')
				ssnBtn.classList.remove('not_done');
				ssnBtn.classList.add('done');
			}
		}
		const invsStyleInput = document.querySelectorAll('.input_invs_style');
		const invsStyleBtn = document.querySelector('.btn_invs_style');


		invsStyleInput.forEach(function (sinInvsStyleInput) {
			sinInvsStyleInput.onclick = () => {
				invsStyleBtn.classList.remove('not_done');
				invsStyleBtn.removeAttribute('disabled');
				invsStyleBtn.classList.add('done');
			}
		})
		const firstNameField = document.querySelector('.first_name_field');
		const lastNameField = document.querySelector('.last_name_field');
		const namesBtn = document.querySelector('.names_btn');

		firstNameField.onkeyup = () => {
			if (firstNameField.value.length < 1 || lastNameField.value.length < 1) {
				namesBtn.setAttribute('disabled', 'true');
				namesBtn.classList.add('not_done');
			} else {
				namesBtn.removeAttribute('disabled');
				namesBtn.classList.remove('not_done');
				namesBtn.classList.add('done');
			}
		}
		
		lastNameField.onkeyup = () => {
			if (firstNameField.value.length < 1 || lastNameField.value.length < 1) {
				namesBtn.setAttribute('disabled', 'true');
				namesBtn.classList.add('not_done');
			} else {
				namesBtn.removeAttribute('disabled');
				namesBtn.classList.remove('not_done');
				namesBtn.classList.add('done');
			}
		}
		const countryResidenceSelect = document.querySelector('.country_residence_select');
		const countryCitizenSelect = document.querySelector('.country_citizen_select');
		const countrySelectBtn = document.querySelector('.country_select_btn');

		countryResidenceSelect.onchange = () => {
			if (countryResidenceSelect.selected != true && countryCitizenSelect.selected != true) {
				countrySelectBtn.removeAttribute('disabled');
				countrySelectBtn.classList.remove('not_done');
				countrySelectBtn.classList.add('done');
			} else {
				countrySelectBtn.setAttribute('disabled', true);
				countrySelectBtn.classList.add('not_done');
				countrySelectBtn.classList.remove('done');
			}
		}
		
		const addressLine1 = document.getElementById("addressLine1");
		// const addressLine2 = document.getElementById("addressLine2");
		const city = document.getElementById("city");
		const state = document.getElementById("state");
		const zipCode = document.getElementById("zipCode");
		const phoneNumber = document.getElementById("phoneNumber");
		const continueButton = document.getElementById("13");

		function checkValue() {
			if (addressLine1.value != '' && city.value != '' && zipCode.value != '' && phoneNumber.value != '') {
				continueButton.removeAttribute('disabled');
				continueButton.classList.remove('not_done');
				continueButton.classList.add('done');
			} else {
				continueButton.setAttribute('disabled', true);
				continueButton.classList.add('not_done');
				continueButton.classList.remove('done');
			}
		}
		
		addressLine1.onkeyup = () => {
			checkValue();
		}
		// addressLine2.onkeyup = () => {
		// 	checkValue();
		// }
		city.onkeyup = () => {
			checkValue();
		}
		zipCode.onkeyup = () => {
			checkValue();
		}
		phoneNumber.onkeyup = () => {
			checkValue();
		}

		const amountField = document.querySelector('.amount_field');
		const amountError = document.querySelector('.error_amount');
		const amountBtn = document.querySelector('.amount_btn');

		amountField.onkeyup = () => {
			const amountValue = amountField.value.trim();
			if (amountValue === "" || parseFloat(amountValue) < 10) {
				amountError.textContent = "Amount must be at least 10 or not empty.";
				amountBtn.setAttribute('disabled');
				amountBtn.classList.add('not_done');
				amountBtn.classList.remove('done');
			} else {
				amountError.textContent = "";
				amountBtn.removeAttribute('disabled');
				amountBtn.classList.remove('not_done');
				amountBtn.classList.add('done');
			}
		}
		


		const onceMonthBtn = document.querySelector('.once_month_btn');
		const twiceMonthBtn = document.querySelector('.twice_month_btn');
		const onceMonthDiv = document.querySelector('.once_month_div');
		const twiceMonthDiv = document.querySelector('.twice_month_div');
		// const weeklyDiv = document.querySelector('.weekly_other_div');
		const weeklyOtherDiv = document.querySelector('.weekly_other_div');
		const weeklyBtn = document.querySelector('.weekly_btn');
		const weeklyOtherBtn = document.querySelector('.weekly_other_btn');


		onceMonthBtn.onclick = () => {
			onceMonthDiv.style.display = 'block';
			twiceMonthDiv.style.display = 'none';
			// weeklyDiv.style.display = 'none';
			weeklyOtherDiv.style.display = 'none';
		}

		twiceMonthBtn.onclick = () => {
			twiceMonthDiv.style.display = 'block';
			onceMonthDiv.style.display = 'none';
			// weeklyDiv.style.display = 'none';
			weeklyOtherDiv.style.display = 'none';
		}

		weeklyBtn.onclick = () => {
			// weeklyDiv.style.display = 'block';
			onceMonthDiv.style.display = 'none';
			twiceMonthDiv.style.display = 'none';
			weeklyOtherDiv.style.display = 'block';
		}
		weeklyOtherBtn.onclick = () => {
			weeklyOtherDiv.style.display = 'block';
			// weeklyDiv.style.display = 'none';
			onceMonthDiv.style.display = 'none';
			twiceMonthDiv.style.display = 'none';
		}
		
		const invs_setup_btns = document.querySelectorAll(".invs_setup_btn");
		const amount_field = document.getElementById("customAmount");
		const error_amount = document.getElementById("amountError");

		// Function to set the custom amount when a button is clicked
		function setCustomAmount(event) {
			// Clear any previous error message
			error_amount.textContent = "";

			// Remove 'selected' class from all buttons
			invs_setup_btns.forEach(button => button.classList.remove("selected"));

			// Set the custom amount input value based on the button clicked
			if (event.target.id === "btn25") {
				amount_field.value = "$25";
			} else if (event.target.id === "btn50") {
				amount_field.value = "$50";
			} else if (event.target.id === "btn100") {
				amount_field.value = "$100";
			} else if (event.target.id === "btn250") {
				amount_field.value = "$250";
			}
		}

		// Add click event listeners to the buttons
		invs_setup_btns.forEach(button => {
			button.addEventListener("click", setCustomAmount);
		});

		// Function to check if neither a button is selected nor the input field is filled
		function checkAmount() {
			const customAmountValue = amount_field.value.trim();
			const isSelected = Array.from(invs_setup_btns).some(button => button.classList.contains("selected"));

			if (!isSelected && customAmountValue === "") {
				error_amount.textContent = "Please select an amount or enter a custom amount.";
			} else {
				error_amount.textContent = ""; // Clear the error message
			}
		}

		// Add input event listener to the custom amount input field
		amount_field.addEventListener("input", checkAmount);
	</script>
	<script>
		$(document).ready(function() {
            // Function to populate the "Start Date" dropdown based on the selected day
            $("#day_week").change(function() {
                var selectedDay = $(this).val();
                var startDateDropdown = $("#start_date");
                startDateDropdown.empty(); // Clear existing options
                
                if (selectedDay) {
                    // Get the current date
                    var currentDate = new Date();
                    
                    // Find the index of the selected day (0 for Sunday, 1 for Monday, etc.)
                    var selectedDayIndex = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'].indexOf(selectedDay);
                    
                    // Calculate the date of the next selected day
                    var nextDate = new Date(currentDate);
                    nextDate.setDate(currentDate.getDate() + (selectedDayIndex + 7 - currentDate.getDay()) % 7);
                    
                    // Add the selected day as the first option
                    startDateDropdown.append(new Option(formatDate(nextDate), formatDate(nextDate)));
                    
                    // Add three more options with dates starting from the next occurrence of the selected day
                    for (var i = 0; i < 3; i++) {
                        nextDate.setDate(nextDate.getDate() + 7);
                        
                        // Add each date as an option
                        startDateDropdown.append(new Option(formatDate(nextDate), formatDate(nextDate)));
                    }
                } else {
                    // If no day is selected, show a default option
                    startDateDropdown.append(new Option("Select a day first", ""));
                }
            });
            
            // Function to format a date as YYYY-MM-DD
            function formatDate(date) {
                var year = date.getFullYear();
                var month = (date.getMonth() + 1).toString().padStart(2, '0');
                var day = date.getDate().toString().padStart(2, '0');
                return year + '-' + month + '-' + day;
            }
        });
		const accountNumber = document.querySelector('.account_number');
		const bankCode = document.querySelector('.bank_code');
		const accountType = document.querySelector('.account_type');
		const submitBtn = document.querySelector('.submit_btn');

		function checkAccountInputs() {
			if (accountNumber.value != '' && bankCode.value != '') {
				submitBtn.classList.remove('not_done');
				submitBtn.classList.add('done');
				submitBtn.removeAttribute('disabled');
			}
		}
		accountNumber.onkeyup = () => {
			checkAccountInputs();
		}
		bankCode.onkeyup = () => {
			checkAccountInputs();
		}
	</script>
	<script>
		$(document).ready(function() {
			// Toggle password visibility when the eye icon is clicked
			$("#togglePassword").click(function() {
				const passwordInput = $("#passwordInput");
				const icon = $("#togglePassword i");
	
				if (passwordInput.attr("type") === "password") {
					passwordInput.attr("type", "text");
					icon.removeClass("fa-eye");
					icon.addClass("fa-eye-slash");
				} else {
					passwordInput.attr("type", "password");
					icon.removeClass("fa-eye-slash");
					icon.addClass("fa-eye");
				}
			});
		});
	</script>
	<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
	<script>
		const nextEmailBtn = document.querySelector('.next_email');
        document.getElementById('email-input').addEventListener('keyup', function() {
            var inputEmail = this.value;
            // Make an AJAX request to check if the email already exists
            // Replace the AJAX code with your actual check for email existence
            // For this example, we'll assume you have a route named 'checkEmail'
            // that checks if the email exists and returns a JSON response.
            axios.get('/checkEmail', { params: { email: inputEmail } })
                .then(function(response) {
                    if (response.data.exists) {
                        document.getElementById('alert-box').style.display = 'block';
						nextEmailBtn.setAttribute('disabled',true);
						nextEmailBtn.classList.add('not_done');
                    } else {
                        document.getElementById('alert-box').style.display = 'none';
						nextEmailBtn.removeAttribute('disabled');
						nextEmailBtn.classList.remove('not_done');
						nextEmailBtn.classList.add('done');
                    }
                })
                .catch(function(error) {
                    console.error(error);
                });
        });
		
    </script>
	@endsection