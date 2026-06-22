@extends('layout.app')
@section('css')
<style>
    .steps {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px !important;
        background: white;
    }
    .not_done{
        background: white !important;
        color: grey !important;
        font-weight: bold !important;
        border: 1px solid #b1b1b1 !important;
    }
    .done {
        background-color: #aa4528 !important;
        color: white !important;
    }
    .bank_label{
        width: 32%;
    }
    @media only screen and (max-width: 600px) {
	h1{
		font-size: 30px !important;
	}
    .bank_label{
        width: 49%;
    }
}
</style>
@endsection
@section('content')
<form action="{{route('bank_info_edit_post')}}" method="POST">
    @csrf
    @method("PUT")
    <div class="card-body p-1 step mt-5" style="display: block">
        <div class="step_14_div steps">
            <div class="heading_main">
                <h1>Please choose a source of funds.</h1>
            </div>
            <div class="input_field">
                <div>
                    <label class="d-flex">
                        <input checked style="margin-right: 5px;" type="radio" name="x"
                            class="form-check-input custom_radio" checked>
                        <span>
                            <p style="font-weight: 500;margin:0px;">Link a bank account</p>
                            <label class="label" style="font-weight: 500; font-size: 10px;">Use your
                                online banking credentials to securely connect a bank
                                account.</label>
                        </span>
                    </label>
                    <div class="banks_list_main_div">
                        <div class="d-flex justify-content-between flex-wrap mb-3">
                            <label class="bank_label mb-3">
                                <input type="radio" class="next_cs" name="name_bank" value="JPMorgan Chase & Co." style="display:none;">
                                <div class="bank">
                                    <img src="{{asset('frontend/images/JPMorgan-Chase-&-Co..jpg')}}" alt="">
                                    @if(Auth()->user()->account_info->name_bank == 'JPMorgan Chase & Co.')
                                        <p>Current Selected Bank</p>
                                    @endif
                                </div>
                            </label>
                            <label class="bank_label mb-3">
                                <input type="radio" class="next_cs" name="name_bank" value="Bank of America" style="display:none;">
                                <div class="bank">
                                    <img src="{{asset('frontend/images/Bank-of-America.jpg')}}" alt="">
                                    @if(Auth()->user()->account_info->name_bank == 'Bank of America')
                                        <p>Current Selected Bank</p>
                                    @endif
                                </div>
                            </label>
                            <label class="bank_label mb-3">
                                <input type="radio" class="next_cs" name="name_bank" value="Wells Fargo & Co." style="display:none;">
                                <div class="bank">
                                    <img src="{{asset('frontend/images/Wells-Fargo-&-Co..jpg')}}" alt="">
                                    @if(Auth()->user()->account_info->name_bank == 'Wells Fargo & Co.')
                                        <p>Current Selected Bank</p>
                                    @endif
                                </div>
                            </label>
                        
                            <label class="bank_label mb-3">
                                <input type="radio" class="next_cs" name="name_bank" value="Citibank (Citigroup)" style="display:none;">
                                <div class="bank">
                                    <img src="{{asset('frontend/images/Citibank-(Citigroup).jpg')}}" alt="">
                                    @if(Auth()->user()->account_info->name_bank == 'Citibank (Citigroup)')
                                        <p>Current Selected Bank</p>
                                    @endif
                                </div>
                            </label>
                            <label class="bank_label mb-3">
                                <input type="radio" class="next_cs" name="name_bank" value="Goldman Sachs Group, Inc." style="display:none;">
                                <div class="bank">
                                    <img src="{{asset('frontend/images/Goldman-Sachs-Group,-Inc..jpg')}}" alt="">
                                    @if(Auth()->user()->account_info->name_bank == 'Goldman Sachs Group, Inc.')
                                        <p>Current Selected Bank</p>
                                    @endif
                                </div>
                            </label>
                            <label class="bank_label mb-3">
                                <input type="radio" class="next_cs" name="name_bank" value="Morgan Stanley" style="display:none;">
                                <div class="bank">
                                    <img src="{{asset('frontend/images/Morgan Stanley.jpg')}}" alt="">
                                    @if(Auth()->user()->account_info->name_bank == 'Morgan Stanley')
                                        <p>Current Selected Bank</p>
                                    @endif
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="card-body p-2 step mb-5" style="display: none">
    <div class="step_14_div steps">
        <div class="heading_main">
            <h1>Enter Your Bank Account Details</h1>
        </div>
        <div class="input_field">
            <div>
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Account Number</label>
                                <input type="number" class="form-control account_number" name="account_number" value="{{ Auth()->user()->account_info->account_number}}">
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Bank Code</label>
                                <input type="number" class="form-control bank_code" name="bank_code" value="{{ Auth()->user()->account_info->bank_code}}">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Select Account Type</label>
                                <select name="account_type" class="form-control account_type">
                                    <option value="savings" {{ Auth()->user()->account_info->account_type == 'savings' ? 'selected' : ''}}>Savings</option>
                                    <option value="checking" {{ Auth()->user()->account_info->account_type == 'checking' ? 'selected' : ''}}>Checking</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="buttons mt-3">
            <button type="button" class="back_cs btn btn-sm btn-outline-warning">Back</button>
            <button type="submit" class="btn btn-primary float-end done submit_btn">Update</button>
        </div>
    </div>
</div>
</form>

@endsection
@section('js')
<script>
    const nextBtns = document.querySelectorAll('.next_cs');
    const backBtn = document.querySelector('.back_cs');
    const secOne = document.querySelector('.p-1');
    const secTwo = document.querySelector('.p-2');
    const accountNumber = document.querySelector('.account_number');
    const bankCode = document.querySelector('.bank_code');
    const submitBtn = document.querySelector('.submit_btn');

    nextBtns.forEach(function(nextBtn) {
        nextBtn.onclick = () => {
            secOne.style.display = 'none';
            secTwo.style.display = 'block';
        }
    })
    backBtn.onclick = () => {
        secOne.style.display = 'block';
        secTwo.style.display = 'none';
        }
        function checkAccountFields() {
            if(accountNumber.value == '' || bankCode.value == '') {
                submitBtn.setAttribute('disabled',true);
                submitBtn.classList.remove('done');
                submitBtn.classList.add('not_done');
            } else {
                submitBtn.removeAttribute('disabled');
                submitBtn.classList.remove('not_done');
                submitBtn.classList.add('done');
            }
        }
        window.onload = () => {
            checkAccountFields();
        }
        accountNumber.onkeyup = () => {
            checkAccountFields();
        }
        bankCode.onkeyup = () => {
            checkAccountFields();
        }
</script>
@endsection