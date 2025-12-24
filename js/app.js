function login(){
    fetch("api/login.php",{
        method:"POST",
        body:new URLSearchParams({
            username:username.value,
            password:password.value
        })
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status=="ok"){
            localStorage.setItem("id_peminjam",data.id);
            location.href="dashboard.html";
        }else{
            alert("Login gagal");
        }
    });
}

function cekStatus(){
    let id = localStorage.getItem("id_peminjam");
    fetch("api/cek_status.php?id="+id)
    .then(res=>res.json())
    .then(d=>{
        if(d.belum_lunas>0){
            status.innerHTML="<span class='red'>Masih ada pinjaman belum lunas</span>";
            ajukan.disabled=true;
        }else{
            status.innerHTML="<span class='green'>Tidak ada tunggakan</span>";
        }
    });
}

function loadAllPinjaman(){
    fetch("api/get_all_pinjaman.php")
    .then(res=>res.json())
    .then(d=>{
        let html="";
        d.forEach(x=>{
            html+=`
            <tr>
                <td>${x.id_pinjaman}</td>
                <td>${x.nama}</td>
                <td>${x.jumlah}</td>
                <td>${x.status}</td>
                <td>
                    <input id="bayar${x.id_pinjaman}" type="number">
                    <button onclick="bayar(${x.id_pinjaman})">Bayar</button>
                </td>
            </tr>`;
        });
        tabel.innerHTML=html;
    });
}

function bayar(id){
    let j = document.getElementById("bayar"+id).value;
    fetch("api/bayar.php",{
        method:"POST",
        body:new URLSearchParams({
            id_pinjaman:id,
            jumlah:j
        })
    })
    .then(()=>loadAllPinjaman());
}

function loginAdmin(){
    fetch("api/admin_login.php",{
        method:"POST",
        body:new URLSearchParams({
            username:username.value,
            password:password.value
        })
    })
    .then(res=>res.json())
    .then(d=>{
        if(d.status=="ok"){
            localStorage.setItem("admin","true");
            location.href="admin.html";
        }else{
            alert("Login admin gagal");
        }
    });
}

function logout(){
    localStorage.clear();
    location.href="index.html";
}


