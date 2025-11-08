<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TPiPay Register</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif}
    body{min-height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(to bottom right,#e0f2ff,#c4b5fd)}
    .register-container{max-width:600px;width:100%;background:#fff;padding:2rem;border-radius:2rem;box-shadow:0 10px 30px rgba(0,0,0,0.1)}
    .logo{text-align:center;margin-bottom:1.5rem}
    .logo h1{font-size:2rem;font-weight:700;color:#4f46e5}
    .logo p{color:#6b7280;font-size:.875rem;margin-top:.25rem}
    form{display:flex;flex-direction:column;gap:1.25rem}
    label{font-weight:500;color:#374151;margin-bottom:.25rem;display:block}
    input[type=text],input[type=email],input[type=password],input[type=number],select{width:100%;padding:.75rem 1rem;border:1px solid #d1d5db;border-radius:1rem;outline:none;transition:all .2s ease}
    input:focus,select:focus{border-color:#4f46e5;box-shadow:0 0 0 3px rgba(79,70,229,.2)}
    button{background:linear-gradient(to right,#4f46e5,#3b82f6);color:#fff;font-weight:600;padding:.75rem;border:none;border-radius:1rem;cursor:pointer;transition:all .3s ease}
    button:hover{background:linear-gradient(to right,#3b82f6,#6366f1)}
    .error{color:#dc2626;font-size:.875rem;margin-top:.25rem}
    .services-box{display:flex;flex-direction:column;gap:.5rem;padding:.75rem;border:1px solid #d1d5db;border-radius:1rem}
    .summary{margin-top:1rem;padding:1rem;background:#f9fafb;border-radius:1rem;border:1px solid #d1d5db;font-size:.9rem}
    .summary strong{display:block;margin-bottom:.5rem}
  </style>
</head>
<body>
<div class="register-container">
  <div class="logo">
    <h1>{{ $companyName }}</h1>
    <p>Add New User account securely</p>
  </div>

  @if(session('status'))
    <div class="error text-center mb-4">{{ session('status') }}</div>
  @endif

  @php $currentUser = auth()->user(); @endphp

  <form action="{{ route('admin.register') }}" method="POST" id="register-form">
    @csrf

    <!-- Role -->
    <div>
      <label for="role">Role</label>
      @if($currentUser && $currentUser->role==='reseller')
        <input type="text" id="role" name="role" value="enduser" readonly style="width:100%;padding:.75rem 1rem;border:1px solid #d1d5db;border-radius:1rem;background:#f0f0f0;">
      @else
        <select id="role" name="role" required>
          <option value="">-- Select Role --</option>
          <option value="reseller" {{ old('role')=='reseller'?'selected':'' }}>Reseller</option>
          <option value="staff" {{ old('role')=='staff'?'selected':'' }}>Staff</option>
          <option value="support" {{ old('role')=='support'?'selected':'' }}>Support</option>
          <option value="legal" {{ old('role')=='legal'?'selected':'' }}>Legal</option>
          <option value="account" {{ old('role')=='account'?'selected':'' }}>Account</option>
          <option value="enduser" {{ old('role')=='enduser'?'selected':'' }}>Enduser</option>
        </select>
      @endif
      @error('role')<div class="error">{{ $message }}</div>@enderror
    </div>

    <!-- Basic Info -->
    <div>
      <label for="iname">Name</label>
      <input type="text" id="iname" name="iname" value="{{ old('iname') }}" placeholder="Enter Name here" required>
      @error('iname')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required>
      @error('email')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label for="phone">Phone Number</label>
      <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your WhatsApp number">
      @error('phone')<div class="error">{{ $message }}</div>@enderror
    </div>

    <!-- Extra Fields -->
    <div id="extra-fields" style="display:none;">
      <div id="company-name-container" style="display:none;">
        <label for="company_name">Company Name</label>
        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}">
      </div>
      <div id="domain-name-container" style="display:none;">
        <label for="domain_name">Domain Name</label>
        <input type="text" id="domain_name" name="domain_name" value="{{ old('domain_name') }}">
      </div>

      <!-- Services -->
      <div class="services-box">
        <label for="main_service">Main Service</label>
        <select id="main_service" name="main_service">
          <option value="">-- Select Main Service --</option>
          @foreach($services as $service)
            @if(is_null($service->parent_id))
              <option value="{{ $service->id }}" {{ old('main_service')==$service->id?'selected':'' }}>{{ $service->name }}</option>
            @endif
          @endforeach
        </select>

        <div id="subservice-container" style="display:none;margin-top:1rem;">
          <label for="sub_service">Sub Service</label>
          <select id="sub_service" name="sub_service">
            <option value="">-- Select Sub Service --</option>
          </select>
        </div>

        <div id="provider-container" style="display:none;margin-top:1rem;">
          <label for="provider">Provider</label>
          <select id="provider" name="provider">
            <option value="">-- Select Provider --</option>
          </select>
        </div>

        <div id="circle-container" style="display:none;margin-top:1rem;">
          <label for="circle">Circle</label>
          <select id="circle" name="circle">
            <option value="">-- Select Circle --</option>
          </select>
        </div>

        <div id="cost-container" style="display:none;margin-top:1rem;">
          <label>Monthly Cost</label>
          <input type="text" id="monthly_cost" name="monthly_cost" readonly>
        </div>

        <div id="tenure-container" style="display:none;margin-top:1rem;">
          <label for="tenure">Tenure (Months)</label>
          <div style="display:flex;align-items:center;gap:0.5rem">
            <button type="button" id="decrease-tenure">-</button>
            <input type="number" id="tenure" name="tenure" value="1" min="1" style="width:60px;text-align:center">
            <button type="button" id="increase-tenure">+</button>
          </div>
        </div>

        <div id="setup-container" style="display:block;margin-top:1rem;">
          <label for="setup_cost">Setup Cost (Optional)</label>
          <input type="number" step="0.01" id="setup_cost" name="setup_cost" value="{{ old('setup_cost', 0) }}" placeholder="0.00">
        </div>

        <div id="discount-container" style="display:block;margin-top:1rem;">
          <label for="discount_type">Discount Type</label>
          <select id="discount_type" name="discount_type">
            <option value="none" {{ old('discount_type')=='none'?'selected':'' }}>None</option>
            <option value="flat" {{ old('discount_type')=='flat'?'selected':'' }}>Flat (₹)</option>
            <option value="percent" {{ old('discount_type')=='percent'?'selected':'' }}>Percent (%)</option>
          </select>
          <div style="margin-top:.5rem;">
            <label for="discount_value">Discount Value</label>
            <input type="number" step="0.01" id="discount_value" name="discount_value" value="{{ old('discount_value', 0) }}" placeholder="0">
            @error('discount_value')<div class="error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      <!-- Scheme & Advance -->
      <div>
        <label for="scheme_id">Select Scheme</label>
        <select id="scheme_id" name="scheme_id">
          <option value="">-- Select Scheme --</option>
          @foreach($schemes as $scheme)
            <option value="{{ $scheme->id }}" {{ old('scheme_id')==$scheme->id?'selected':'' }}>{{ $scheme->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="advance_payment">Advance Payment Received</label>
        <input type="number" id="advance_payment" name="advance_payment" value="{{ old('advance_payment') }}">
      </div>

      <!-- Summary -->
      <div class="summary">
        <strong>Total Services Selected: <span id="total-count">0</span></strong>
        <ul id="selected-services-list"></ul>
        <div><strong>Payable Amount:</strong> ₹<span id="payable-amount">0</span></div>
      </div>
    </div>

    <!-- Passwords -->
    <div>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <div>
      <label for="password_confirmation">Confirm Password</label>
      <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>

    <button type="submit">Register</button>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const roleSelect = document.getElementById('role');
  const extraFields = document.getElementById('extra-fields');
  const companyContainer = document.getElementById('company-name-container');
  const domainContainer = document.getElementById('domain-name-container');
  const form = document.getElementById('register-form');

  const mainSelect = document.getElementById('main_service');
  const subContainer = document.getElementById('subservice-container');
  const subSelect = document.getElementById('sub_service');
  const providerContainer = document.getElementById('provider-container');
  const providerSelect = document.getElementById('provider');
  const circleContainer = document.getElementById('circle-container');
  const circleSelect = document.getElementById('circle');
  const costContainer = document.getElementById('cost-container');
  const monthlyCost = document.getElementById('monthly_cost');
  const tenureContainer = document.getElementById('tenure-container');
  const tenureSelect = document.getElementById('tenure');
  const advancePayment = document.getElementById('advance_payment');
  const setupCost = document.getElementById('setup_cost');
  const discountType = document.getElementById('discount_type');
  const discountValue = document.getElementById('discount_value');
  const payableAmount = document.getElementById('payable-amount');
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  function toggleExtraFields(){
    const roleVal = roleSelect?.value || roleSelect?.getAttribute('value');
    if(['reseller','enduser'].includes(roleVal)){
      extraFields.style.display='block';
      extraFields.querySelectorAll('input, select').forEach(el=>el.disabled=false);
      companyContainer.style.display = roleVal==='reseller'?'block':'none';
      domainContainer.style.display = roleVal==='reseller'?'block':'none';
    } else {
      extraFields.style.display='none';
      extraFields.querySelectorAll('input, select').forEach(el=>el.disabled=true);
    }
  }

  if(roleSelect){ toggleExtraFields(); roleSelect.addEventListener('change', toggleExtraFields); }

  form.addEventListener('submit', function(){
    if(roleSelect && !['reseller','enduser'].includes(roleSelect.value)){
      extraFields.querySelectorAll('input, select').forEach(el=>el.disabled=true);
    }
  });

  async function fetchJSON(url){
    const res = await fetch(url,{headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}});
    if(!res.ok) throw new Error('Network error');
    return res.json();
  }

  mainSelect?.addEventListener('change', async function(){
    const id=this.value;
    if(!id){ hideAllSubFields(); return; }
    const data=await fetchJSON(`/admin/services/${id}/subservices`);
    subSelect.innerHTML='<option value="">-- Select Sub Service --</option>';
    data.forEach(s=>subSelect.innerHTML+=`<option value="${s.id}">${s.name}</option>`);
    subContainer.style.display='block';
    hideBelow('sub');
  });

  subSelect?.addEventListener('change', async function(){
    const id=this.value;
    if(!id){ hideBelow('sub'); return; }
    const data=await fetchJSON(`/admin/subservices/${id}/providers`);
    providerSelect.innerHTML='<option value="">-- Select Provider --</option>';
    data.forEach(p=>providerSelect.innerHTML+=`<option value="${p.id}">${p.name}</option>`);
    providerContainer.style.display='block';
    hideBelow('provider');
  });

  providerSelect?.addEventListener('change', async function(){
    const id=this.value;
    if(!id){ hideBelow('provider'); return; }
    const data=await fetchJSON(`/admin/providers/${id}/circles`);
    circleSelect.innerHTML='<option value="">-- Select Circle --</option>';
    data.forEach(c=>circleSelect.innerHTML+=`<option value="${c.id}" data-cost="${c.monthly_price}">${c.name}</option>`);
    circleContainer.style.display='block';
    hideBelow('circle');
  });

  circleSelect?.addEventListener('change', function(){
    const option=this.selectedOptions[0];
    if(!option?.dataset.cost){ costContainer.style.display='none'; tenureContainer.style.display='none'; return; }
    monthlyCost.value=option.dataset.cost;
    costContainer.style.display='block';
    tenureContainer.style.display='block';
    updateSummary();
  });

  document.getElementById('decrease-tenure')?.addEventListener('click', ()=>{tenureSelect.value=Math.max(1,parseInt(tenureSelect.value)-1); updateSummary();});
  document.getElementById('increase-tenure')?.addEventListener('click', ()=>{tenureSelect.value=parseInt(tenureSelect.value)+1; updateSummary();});
  tenureSelect?.addEventListener('input', updateSummary);
  [advancePayment, monthlyCost, setupCost, discountType, discountValue].forEach(el=>el.addEventListener('input', updateSummary));

  function updateSummary(){
    const monthly=parseFloat(monthlyCost?.value)||0;
    const tenure=parseInt(tenureSelect?.value)||1;
    const setup=parseFloat(setupCost?.value)||0;
    const advance=parseFloat(advancePayment?.value)||0;
    const dType=discountType?.value||'none';
    let dVal=parseFloat(discountValue?.value)||0;
    if(dType==='percent' && dVal>100){ dVal=100; discountValue.value=100; }
    if(dVal<0){ dVal=0; discountValue.value=0; }
    const gross=(monthly*tenure)+setup;
    let dAmt=0;
    if(dType==='percent'){ dAmt=(dVal/100)*gross; }
    else if(dType==='flat'){ dAmt=dVal; }
    if(dAmt>gross) dAmt=gross;
    const payable=Math.max(gross-dAmt-advance,0);
    payableAmount.textContent=payable.toFixed(2);
  }

  function hideBelow(level){
    if(level==='sub'){ providerContainer.style.display='none'; circleContainer.style.display='none'; costContainer.style.display='none'; tenureContainer.style.display='none'; }
    else if(level==='provider'){ circleContainer.style.display='none'; costContainer.style.display='none'; tenureContainer.style.display='none'; }
    else if(level==='circle'){ costContainer.style.display='none'; tenureContainer.style.display='none'; }
  }
  function hideAllSubFields(){ hideBelow('sub'); }
});
</script>
</body>
</html>
