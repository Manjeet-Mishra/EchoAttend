<x-app-layout>

<form method="POST" action="{{ route('convenience.save') }}" enctype="multipart/form-data">
@csrf
<input type="hidden" name="type" value="local">

<style>

html { scroll-behavior:smooth; }

body{
    background:#f4f6f9;
    font-family: Arial, sans-serif;
}

/* ===== Bill Icon Upload ===== */

.file-label{
    cursor:pointer;
    font-size:18px;
    display:inline-block;
    position:relative;
}

.file-label input[type="file"]{
    display:none;
}

/* Hover effect */
.file-label:hover{
    transform:scale(1.1);
}
.main-wrapper{
    max-width:1200px;
    margin:70px auto 30px;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.form-title{
    text-align:center;
    font-size:20px;
    font-weight:700;
    margin-bottom:20px;
}

.info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
    margin-bottom:20px;
}

.info-box{
    display:flex;
    flex-direction:column;
}

.info-box label{
    font-weight:600;
    margin-bottom:5px;
}

.info-box input{
    padding:8px;
    border:1px solid #ccc;
    border-radius:6px;
}

/* ================= TABLE ================= */

.table-responsive{
    overflow-x:auto;
    -webkit-overflow-scrolling: touch;
}

.expense-table{
    width:100%;
    border-collapse:collapse;
}

.expense-table th,
.expense-table td{
    border:1px solid #ddd;
    padding:8px;
    font-size:13px;
}

.expense-table th{
    background:#f1f3f5;
    text-align:center;
}

.expense-table input,
.expense-table select{
    width:100%;
    padding:6px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:13px;
}

.expense-table input:focus,
.expense-table select:focus{
    outline:none;
    border-color:#17a2b8;
    box-shadow:0 0 5px rgba(23,162,184,0.3);
}

/* ===== DESKTOP COLUMN CONTROL ===== */

@media (min-width:769px){

.expense-table{
    table-layout:fixed;
}

.expense-table th:nth-child(1),
.expense-table td:nth-child(1){ width:90px; }

.expense-table th:nth-child(2),
.expense-table td:nth-child(2){ width:180px; }

.expense-table th:nth-child(3),
.expense-table td:nth-child(3){ width:180px; }

.expense-table th:nth-child(4),
.expense-table td:nth-child(4){ width:220px; }

.expense-table th:nth-child(5),
.expense-table td:nth-child(5){ width:150px; }

.expense-table th:nth-child(6),
.expense-table td:nth-child(6){ width:85px; text-align:center; }

.expense-table th:nth-child(7),
.expense-table td:nth-child(7){ width:100px; text-align:center; }

.expense-table th:nth-child(8),
.expense-table td:nth-child(8){ width:60px; text-align:center; }

.expense-table th:nth-child(9),
.expense-table td:nth-child(9){ width:70px; text-align:center; }

}

/* ===== FILE ICON STYLE ===== */

input[type="file"]{
    color:transparent;
    width:40px;
}

input[type="file"]::file-selector-button{
    visibility:hidden;
}

input[type="file"]::before{
    content:"📎";
    font-size:18px;
    cursor:pointer;
}

/* ===== BUTTONS ===== */

.btn{
    padding:8px 14px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    font-size:14px;
}

.btn-add{ background:#17a2b8; color:white; }
.btn-submit{ background:#28a745; color:white; }
.btn-print{ background:#6c757d; color:white; }
.btn-delete{ background:#dc3545; color:white; }

.button-group{
    margin-top:20px;
    text-align:center;
}

.total-box{
    text-align:right;
    margin-top:15px;
    font-weight:bold;
    font-size:16px;
}

/* ===== MOBILE DESIGN ===== */

@media(max-width:768px){

.info-grid{ grid-template-columns:1fr; }

.expense-table thead{ display:none; }

.expense-table tr{
    display:block;
    margin-bottom:15px;
    background:#fafafa;
    padding:10px;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.expense-table td{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border:none;
    padding:6px 0;
}

.expense-table td::before{
    content: attr(data-label);
    font-weight:600;
}

.expense-table input,
.expense-table select{
    width:55%;
}

.button-group{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.btn{ width:100%; }

.total-box{
    position:sticky;
    bottom:0;
    background:white;
    padding:10px;
    border-top:1px solid #ddd;
}

}

</style>

<div class="main-wrapper">

<div class="form-title">LOCAL CONVEYANCE REIMBURSEMENT FORM</div>

<div class="info-grid">
<div class="info-box"><label>Employee Name</label><input type="text" value="{{ auth()->user()->name }}" readonly></div>
<div class="info-box"><label>Employee Code</label><input type="text" value="{{ auth()->user()->employee_code ?? '' }}" readonly></div>
<div class="info-box"><label>Department</label><input type="text" value="{{ auth()->user()->department ?? '' }}" readonly></div>
<div class="info-box"><label>Designation</label><input type="text" value="{{ auth()->user()->designation ?? '' }}" readonly></div>
</div>

<div class="table-responsive">
<table class="expense-table">
<thead>
<tr>
<th>Date</th>
<th>From</th>
<th>To</th>
<th>Purpose</th>
<th>Mode</th>
<th>KM</th>
<th>Amount</th>
<th>Bill</th>
<th>Action</th>
</tr>
</thead>
<tbody id="tableBody"></tbody>
</table>
</div>

<div class="total-box">
Total Amount: ₹ <span id="grand_total">0.00</span>
</div>

<input type="hidden" name="total_amount" id="total_input">

<div class="button-group">
<button type="button" onclick="addRow()" class="btn btn-add">+ Add Row</button>
<button type="button" onclick="window.print()" class="btn btn-print">Print</button>
<button type="submit" class="btn btn-submit">Submit</button>
</div>

</div>
</form>

<script>

let index = 0;
const ratePerKm = 2.5;

addRow();

function addRow(){

let row = `
<tr>
<td data-label="Date"><input type="date" name="items[${index}][travel_date]" required></td>
<td data-label="From"><input type="text" name="items[${index}][from_location]" required></td>
<td data-label="To"><input type="text" name="items[${index}][to_location]" required></td>
<td data-label="Purpose"><input type="text" name="items[${index}][purpose]" required></td>
<td data-label="Mode">
<select name="items[${index}][mode_of_transport]" onchange="handleMode(this)" required>
<optgroup label="Public Transport">
<option value="Bus">Bus</option>
<option value="Metro">Metro</option>
<option value="Train">Train</option>
<option value="Auto-rickshaw">Auto-rickshaw</option>
<option value="E-rickshaw">E-rickshaw</option>
</optgroup>
<optgroup label="Own Vehicle">
<option value="Bike">Bike</option>
<option value="Car">Car</option>
<option value="Scooter">Scooter</option>
</optgroup>
<optgroup label="Booking">
<option value="Auto">Auto</option>
<option value="Moto">Moto</option>
<option value="Cab">Cab</option>
</optgroup>
</select>
</td>
<td data-label="KM"><input type="number" step="0.1" name="items[${index}][kilometer]" class="km" oninput="handleKM(this)"></td>
<td data-label="Amount"><input type="number" step="0.01" name="items[${index}][amount]" class="amount" oninput="updateTotal()"></td>
<td data-label="Bill">
    <label class="file-label">
        📎
        <input type="file" name="items[${index}][attachment]" class="bill">
    </label>
</td>
<td data-label="Action"><button type="button" onclick="deleteRow(this)" class="btn btn-delete">🗑</button></td>
</tr>
`;

document.getElementById("tableBody").insertAdjacentHTML("beforeend", row);
index++;

window.scrollTo({ top: document.body.scrollHeight, behavior:'smooth' });
}

function deleteRow(btn){
btn.closest("tr").remove();
updateTotal();
}

function handleKM(input){
const row = input.closest("tr");
const mode = row.querySelector("select").value;
const km = parseFloat(input.value)||0;
const amountField = row.querySelector(".amount");

if(["Bike","Car","Scooter"].includes(mode)){
amountField.value = (km * ratePerKm).toFixed(2);
updateTotal();
}
}

function handleMode(select){
const row = select.closest("tr");
const attachment = row.querySelector(".bill");
const amountField = row.querySelector(".amount");

if(["Auto","Moto","Cab"].includes(select.value)){
attachment.required = true;
amountField.readOnly = false;
}
else if(["Bike","Car","Scooter"].includes(select.value)){
attachment.required = false;
amountField.readOnly = true;
}
else{
attachment.required = false;
amountField.readOnly = false;
}
}

function updateTotal(){
let total=0;
document.querySelectorAll(".amount").forEach(i=>{
total+=parseFloat(i.value)||0;
});
document.getElementById("grand_total").innerText = total.toFixed(2);
document.getElementById("total_input").value = total.toFixed(2);
}
document.addEventListener("change", function(e){
    if(e.target.classList.contains("bill")){
        e.target.parentElement.style.color = "blue";
    }
});

</script>

@if(session('download_pdf'))
<div style="margin:20px;padding:15px;background:#d4edda;border:1px solid #c3e6cb;border-radius:6px;">
    <strong>Thanks for using EchoAttend!</strong><br>
    Your conveyance has been submitted to your manager.<br><br>

    <a href="{{ route('conveyance.pdf', session('download_pdf')) }}"
       class="btn btn-submit"
       target="_blank"
       style="text-decoration:none;">
       Download Your PDF Copy
    </a>
</div>
@endif

</x-app-layout>