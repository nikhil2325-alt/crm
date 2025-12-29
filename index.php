<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NN SOFTWAVE TECHNOLOGY CRM</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{margin:0;font-family:Arial;background:#eef2f7}
.sidebar{
  width:220px;background:#0d6efd;color:#fff;
  position:fixed;top:0;bottom:0;padding:15px
}
.sidebar h5{text-align:center;border-bottom:2px solid #fff;padding-bottom:10px}
.sidebar a{
  display:block;color:#fff;text-decoration:none;
  padding:10px;margin:5px 0;border-radius:6px;font-size:15px
}
.sidebar a:hover{background:#084298}
.main{margin-left:220px;padding:15px}
.card{border:2px solid #333}
input,select,textarea{border:2px solid #333 !important}
.chart-box{height:220px}
@media(max-width:768px){
  .sidebar{position:relative;width:100%}
  .main{margin-left:0}
}
</style>
</head>

<body>

<!-- MODAL -->
<div id="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
<div style="background:#fff;padding:20px;border-radius:10px;min-width:280px;text-align:center">
<p id="modalText"></p>
<button class="btn btn-primary btn-sm" onclick="modalOk()">OK</button>
<button class="btn btn-secondary btn-sm" onclick="closeModal()">Cancel</button>
</div>
</div>

<!-- LOGIN -->
<div id="loginPage" class="container mt-5">
<div class="card p-4 mx-auto" style="max-width:400px">
<h4 class="text-center">Login</h4>
<input id="luser" class="form-control mb-2" placeholder="Username">
<input id="lpass" type="password" class="form-control mb-2" placeholder="Password">
<button class="btn btn-primary w-100" onclick="login()">Login</button>
<p class="text-center mt-2"><a href="#" onclick="showSignup()">Sign Up</a></p>
</div>
</div>

<!-- SIGNUP -->
<div id="signupPage" class="container mt-5" style="display:none">
<div class="card p-4 mx-auto" style="max-width:400px">
<h4 class="text-center">Sign Up</h4>
<input id="suser" class="form-control mb-2" placeholder="Username">
<input id="spass" type="password" class="form-control mb-2" placeholder="Password">
<button class="btn btn-success w-100" onclick="signup()">Register</button>
<p class="text-center mt-2"><a href="#" onclick="showLogin()">Back</a></p>
</div>
</div>

<!-- CRM -->
<div id="crm" style="display:none">
<div class="sidebar">
<h5>CRM</h5>
<a onclick="showPage('dash')">Dashboard</a>
<a onclick="showPage('add')">Add Customer</a>
<a onclick="showPage('list')">Customer List</a>
<a onclick="showPage('follow')">Follow Up</a>
<a onclick="showPage('addUser')" id="adminOnly" style="display:none">Add Users</a>
<a onclick="logout()">Logout</a>
</div>

<div class="main">

<!-- DASHBOARD -->
<div id="dash">
<div class="row text-center g-2 mb-3">
<div class="col-6 col-md-3"><div class="p-2 bg-primary text-white rounded">Total<br><b id="tTotal">0</b></div></div>
<div class="col-6 col-md-3"><div class="p-2 bg-success text-white rounded">Lead<br><b id="tLead">0</b></div></div>
<div class="col-6 col-md-3"><div class="p-2 bg-warning rounded">Follow<br><b id="tFollow">0</b></div></div>
<div class="col-6 col-md-3"><div class="p-2 bg-danger text-white rounded">Closed<br><b id="tClosed">0</b></div></div>
</div>

<div class="card p-3 mb-3">
<h6>Line Chart</h6>
<div class="chart-box"><canvas id="lineChart"></canvas></div>
</div>

<div class="row g-2">
<div class="col-md-6"><div class="card p-2">
<h6>Bar Chart</h6>
<div class="chart-box"><canvas id="barChart"></canvas></div>
</div></div>

<div class="col-md-6"><div class="card p-2">
<h6>Pie Chart</h6>
<div class="chart-box"><canvas id="pieChart"></canvas></div>
</div></div>
</div>
</div>

<!-- ADD CUSTOMER -->
<div id="add" style="display:none">
<div class="card p-3">
<h6>Add Customer</h6>
<div class="row g-2">
<div class="col-md-4"><input id="cname" class="form-control" placeholder="Name"></div>
<div class="col-md-4"><input id="cmobile" class="form-control" placeholder="Mobile"></div>
<div class="col-md-4"><input id="cemail" class="form-control" placeholder="Email"></div>
<div class="col-md-4"><input id="ccompany" class="form-control" placeholder="Company (Optional)"></div>
<div class="col-md-4"><input type="date" id="cdate" class="form-control"></div>
<div class="col-md-4">
<select id="cstatus" class="form-control">
<option>Lead</option><option>Follow Up</option><option>Closed</option>
</select>
</div>
<div class="col-md-6"><input id="caddress" class="form-control" placeholder="Address"></div>
<div class="col-md-6"><textarea id="cnote" class="form-control" placeholder="Notes"></textarea></div>
</div>
<button class="btn btn-primary mt-2" onclick="saveCustomer()">Save</button>
</div>
</div>

<!-- CUSTOMER LIST -->
<div id="list" style="display:none">
<div class="card p-3 table-responsive">
<h6>Customer List</h6>
<div class="row g-2 mb-2">
<div class="col-md-6"><input id="search" class="form-control" placeholder="Search" onkeyup="loadList()"></div>
<div class="col-md-6">
<select id="filter" class="form-control" onchange="loadList()">
<option>All</option><option>Lead</option><option>Follow Up</option><option>Closed</option>
</select>
</div>
</div>
<button class="btn btn-success btn-sm mb-2" onclick="exportExcel()">Export Excel</button>
<table class="table">
<tr><th>Name</th><th>Mobile</th><th>Status</th><th>Date</th><th>Action</th></tr>
<tbody id="custTable"></tbody>
</table>
</div>
</div>

<!-- FOLLOW -->
<div id="follow" style="display:none">
<div class="card p-3 table-responsive">
<h6>Follow Up List</h6>
<table class="table">
<tr><th>Name</th><th>Mobile</th><th>Date</th><th>Action</th></tr>
<tbody id="followTable"></tbody>
</table>
</div>
</div>

<!-- ADD USER -->
<div id="addUser" style="display:none">
<div class="card p-3" style="max-width:400px">
<h6>Add User</h6>
<input id="nu" class="form-control mb-2" placeholder="Username">
<input id="np" class="form-control mb-2" placeholder="Password">
<button class="btn btn-success w-100" onclick="addUser()">Add</button>
</div>
</div>

</div>
</div>

<script>
let modalAction = "close";
let users=JSON.parse(localStorage.getItem("users"))||[{u:"admin",p:"1234"}];
let customers=JSON.parse(localStorage.getItem("customers"))||[];
let currentUser=null,editIndex=-1;
let charts={};

function showSignup(){loginPage.style.display="none";signupPage.style.display="block"}
function showLogin(){signupPage.style.display="none";loginPage.style.display="block"}

function login(){
let u=luser.value,p=lpass.value;
let ok=users.find(x=>x.u==u&&x.p==p);
if(!ok){modalText.innerText="Invalid Login";modal.style.display="flex";return}
currentUser=u;
loginPage.style.display="none";
crm.style.display="block";
adminOnly.style.display=(u=="admin")?"block":"none";
update();
showPage("dash");
}

function signup(){
users.push({u:suser.value,p:spass.value});
localStorage.setItem("users",JSON.stringify(users));
modalText.innerText="User Registered";
modal.style.display="flex";
showLogin();
}

function showPage(p){
["dash","add","list","follow","addUser"].forEach(x=>document.getElementById(x).style.display="none");
document.getElementById(p).style.display="block";
if(p=="list")loadList();
if(p=="follow")loadFollow();
}

function saveCustomer(){
if(!cmobile.value){
modalText.innerText="Mobile number is required";
modal.style.display="flex";
return;
}
let obj={
name:cname.value,mobile:cmobile.value,email:cemail.value,
company:ccompany.value,address:caddress.value,
note:cnote.value,status:cstatus.value,date:cdate.value
};
if(editIndex==-1)customers.push(obj);else customers[editIndex]=obj;
editIndex=-1;
update();
modalText.innerText="Customer Saved";
modal.style.display="flex";
}

function loadList(){
custTable.innerHTML="";
let s=search.value.toLowerCase(),f=filter.value;
customers.forEach((c,i)=>{
if((c.name.toLowerCase().includes(s)||c.mobile.includes(s))&&(f=="All"||c.status==f)){
custTable.innerHTML+=`<tr>
<td>${c.name}</td><td>${c.mobile}</td><td>${c.status}</td><td>${c.date}</td>
<td>
<button class="btn btn-sm btn-warning" onclick="edit(${i})">Edit</button>
<button class="btn btn-sm btn-danger" onclick="del(${i})">Del</button>
</td></tr>`;
}});
}

function edit(i){
let c=customers[i];editIndex=i;showPage("add");
cname.value=c.name;cmobile.value=c.mobile;cemail.value=c.email;
ccompany.value=c.company;caddress.value=c.address;
cnote.value=c.note;cstatus.value=c.status;cdate.value=c.date;
}

function del(i){customers.splice(i,1);update();loadList()}

function loadFollow(){
followTable.innerHTML="";
customers.forEach((c,i)=>{
if(c.status=="Follow Up"){
followTable.innerHTML+=`<tr><td>${c.name}</td><td>${c.mobile}</td><td>${c.date}</td>
<td><button class="btn btn-sm btn-success" onclick="closeFollow(${i})">Done</button></td></tr>`;
}});
}

function closeFollow(i){customers[i].status="Closed";update();loadFollow()}

function update(){
localStorage.setItem("customers",JSON.stringify(customers));
tTotal.innerText=customers.length;
tLead.innerText=customers.filter(x=>x.status=="Lead").length;
tFollow.innerText=customers.filter(x=>x.status=="Follow Up").length;
tClosed.innerText=customers.filter(x=>x.status=="Closed").length;
drawCharts();
}

function drawCharts(){
let d=[
Number(tLead.innerText),
Number(tFollow.innerText),
Number(tClosed.innerText)
];
if(charts.l)charts.l.destroy();
if(charts.b)charts.b.destroy();
if(charts.p)charts.p.destroy();

charts.l=new Chart(lineChart,{type:"line",
data:{labels:["Lead","Follow","Closed"],datasets:[{data:d,borderColor:"#0d6efd",fill:true}]},
options:{responsive:true,maintainAspectRatio:false}});

charts.b=new Chart(barChart,{type:"bar",
data:{labels:["Lead","Follow","Closed"],datasets:[{data:d,backgroundColor:["#198754","#ffc107","#dc3545"]}]},
options:{responsive:true,maintainAspectRatio:false}});

charts.p=new Chart(pieChart,{type:"pie",
data:{labels:["Lead","Follow","Closed"],datasets:[{data:d,backgroundColor:["#198754","#ffc107","#dc3545"]}]},
options:{responsive:true,maintainAspectRatio:false}});
}

function addUser(){
users.push({u:nu.value,p:np.value});
localStorage.setItem("users",JSON.stringify(users));
modalText.innerText="User Added";
modal.style.display="flex";
}

function exportExcel(){
let csv="Name,Mobile,Status,Date\n";
customers.forEach(c=>csv+=`${c.name},${c.mobile},${c.status},${c.date}\n`);
let a=document.createElement("a");
a.href=URL.createObjectURL(new Blob([csv]));
a.download="customers.csv";a.click();
}

function logout(){
modakAction="logout";
modalText.innerText="Are you sure you want to logout?";
modal.style.display="flex";
}
function modalOk(){
    if(modalAction==="logout"){
        location.reload();
    }else{
       modal.style.display ="none";
       modalAction = "close";
    }
}

function closeModal(){
     modal.style.display ="none";
       modalAction = "close";
}

</script>

</body>
</html>