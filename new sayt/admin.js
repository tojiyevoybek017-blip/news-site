let PASSWORD = "12345678t";

function login(){
let pass = document.getElementById("pass").value;

if(pass === PASSWORD){
document.getElementById("loginBox").style.display = "none";
document.getElementById("panel").style.display = "block";
loadData();
}else{
alert("❌ Parol noto‘g‘ri!");
}
}

function loadData(){
let reports = JSON.parse(localStorage.getItem("reports")) || [];

let list = document.getElementById("list");
list.innerHTML = "";

if(reports.length === 0){
list.innerHTML = "<p>Murojaatlar yo‘q</p>";
return;
}

reports.forEach((r, index) => {
list.innerHTML += `
<div style="background:#1e293b;margin:10px;padding:10px;border-radius:10px;">
📱 ${r.phone || "Anonim"} <br>
📅 ${r.date} <br>
📝 ${r.message} <br>
<button onclick="del(${index})">O‘chirish</button>
</div>
`;
});
}

function del(i){
let reports = JSON.parse(localStorage.getItem("reports")) || [];
reports.splice(i,1);
localStorage.setItem("reports", JSON.stringify(reports));
loadData();
}