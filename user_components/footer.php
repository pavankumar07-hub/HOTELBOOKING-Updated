<link rel="stylesheet" href="user_css/common.css">

<style>
    :root {
        --primary-gold: #C9A961;
        --primary-gold-light: #D4B876;
        --primary-gold-dark: #B8964D;
        --deep-blue: #1B3B5F;
        --deep-blue-dark: #152E4A;
        --charcoal: #2C3E50;
        --light-gray: #F8F9FA;
        --medium-gray: #DEE2E6;
    }

    /* Footer Styling */
    .footer-section {
        background: linear-gradient(135deg, var(--deep-blue) 0%, var(--deep-blue-dark) 100%);
        color: white;
        margin-top: 80px;
        border-top: 4px solid var(--primary-gold);
        box-shadow: 0 -10px 30px rgba(27, 59, 95, 0.2);
    }

    .footer-section h3 {
        color: white;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 12px;
    }

    .footer-section h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--primary-gold);
    }

    .footer-section h5 {
        color: var(--primary-gold-light);
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-section h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: var(--primary-gold);
    }

    .footer-section p {
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.8;
        font-size: 0.95rem;
    }

    .footer-section a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        padding: 5px 0;
        position: relative;
    }

    .footer-section a::before {
        content: '▸';
        color: var(--primary-gold);
        margin-right: 8px;
        transition: all 0.3s ease;
    }

    .footer-section a:hover {
        color: var(--primary-gold);
        padding-left: 8px;
    }

    .footer-section a:hover::before {
        margin-right: 12px;
    }

    .footer-section a i {
        color: var(--primary-gold);
        margin-right: 8px;
        font-size: 1.1rem;
    }

    /* Footer Bottom */
    .footer-bottom {
        background: var(--deep-blue-dark);
        color: rgba(255, 255, 255, 0.9);
        padding: 15px 0;
        margin: 0;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Alert Styling */
    .custom-alert {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        animation: slideInRight 0.4s ease-out;
    }

    .custom-alert .alert {
        border-radius: 12px;
        border: none;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        font-weight: 600;
    }

    .alert-success {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        color: white;
        border-left: 4px solid #27ae60;
    }

    .alert-danger {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
        border-left: 4px solid #c0392b;
    }

    .alert .btn-close {
        filter: brightness(0) invert(1);
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @media screen and (max-width: 768px) {
        .custom-alert {
            right: 10px;
            left: 10px;
            min-width: auto;
        }
    }
</style>

<!-- footer -->
<div class="container-fluid footer-section bgcolor-nav">
    <div class="container">
        <div class="row py-5">
            <div class="col-lg-4 p-4">
                <h3 class="h-font fw-bold fs-3 mb-2"><?php echo $settings_r['site_title'] ?></h3>
                <p>
                    <?php echo $settings_r['site_about'] ?>
                </p>
            </div>
            <div class="col-lg-4 p-4">
                <h5 class="mb-3">Quick Links</h5>
                <a href="index.php" class="d-block mb-2">Home</a>
                <a href="room.php" class="d-block mb-2">Rooms</a>
                <a href="facilities.php" class="d-block mb-2">Facilities</a>
                <a href="contact.php" class="d-block mb-2">Contact Us</a>
                <a href="about.php" class="d-block mb-2">About Us</a>
            </div>
            <div class="col-lg-4 p-4">
                <h5>Follow Us</h5>
                <?php 
                    if($contact_r['cd_tw']!=''){
                        echo<<<data
                        <a href="$contact_r[cd_tw]" class="d-block mb-2"><i class="bi bi-twitter-x"></i> X </a>
                        data;
                    }
                ?>
                <a href="<?php echo $contact_r['cd_fb'] ?>" class="d-block mb-2"><i class="bi bi-facebook"></i> Facebook</a>
                <a href="<?php echo $contact_r['cd_insta'] ?>" class="d-block"><i class="bi bi-instagram"></i> Instagram</a>
            </div>
        </div>
    </div>
</div>

<h6 class="text-center footer-bottom">Designed and Developed by PK</h6>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<script>
  function alert(type,msg,position='body') {
        let alert_class =  (type == 'success') ? 'alert-success' : 'alert-danger';
        let element = document.createElement('div');
        element.innerHTML = `
            <div class="alert ${alert_class} alert-dismissible fade show " role="alert">
                <strong class="me-3">${msg}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        if(position=='body'){
        document.body.append(element);
        element.classList.add('custom-alert');
        }
        else{
            document.getElementById(position).appendChild(element);
        }
        setTimeout(() => {
        element.remove();
        }, 2000);
    } 

  function setActive() {
    navbar = document.getElementById('nav-bar');
    let a_tags = navbar.getElementsByTagName('a');

    for(i=0;i<a_tags.length;i++) {
      let file = a_tags[i].href.split('/').pop();
      let file_name = file.split('.')[0];

      if(document.location.href.indexOf(file_name)>=0) {
        a_tags[i].classList.add('active');
      }
    }
  }

  let register_form = document.getElementById('register-form');
  register_form.addEventListener('submit',(e)=> {
    e.preventDefault();

    let data = new FormData();
    data.append('name',register_form.elements['name'].value);
    data.append('email',register_form.elements['email'].value);
    data.append('phone_num',register_form.elements['phone_num'].value);
    data.append('address',register_form.elements['address'].value);
    data.append('pincode',register_form.elements['pincode'].value);
    data.append('dob',register_form.elements['dob'].value);
    data.append('password',register_form.elements['password'].value);
    data.append('confirm_pass',register_form.elements['confirm_pass'].value);
    data.append('register','');


    var myModal = document.getElementById('registerModal');
    var modal = bootstrap.Modal.getInstance(myModal);
    modal.hide();

    let xhr = new XMLHttpRequest();
    xhr.open("POST","user_ajax/login_register.php",true);

    xhr.onload = function() {
      if(this.responseText == 'pass_mismatch') {
        alert('error',"password not matched");
      }
      else if(this.responseText == 'email_already'){
        alert('error',"This Email is Already Registered");       
      }
      else if(this.responseText == 'phone_already'){
        alert('error',"This Phone Number is Already Registered");       
      }
      else if(this.responseText == 'mail_failed') {
        alert('error',"Cannot send confirmation mail! server down! try agaain later");       
      }
      else if(this.responseText == 'ins_failed') {
        alert('error',"Registration Failed");       
      }
      else {
        alert('success',"Registration Successfull. confirmation Link Sent to Registered Email.");
        register_form.reset();
      }
    }
    xhr.send(data);
  });

  let login_form = document.getElementById('login-form');
  login_form.addEventListener('submit',(e)=> {
    e.preventDefault();

    let data = new FormData();
    data.append('email_num',login_form.elements['email_num'].value);
    data.append('pass',login_form.elements['pass'].value);
    data.append('user_login','');


    var myModal = document.getElementById('loginModal');
    var modal = bootstrap.Modal.getInstance(myModal);
    modal.hide();

    let xhr = new XMLHttpRequest();
    xhr.open("POST","user_ajax/login_register.php",true);

    xhr.onload = function() {
      if(this.responseText == 'inv_email_mob') {
        alert('error',"Invalid Email or Mobile Number");
      }
      else if(this.responseText == 'not_verified'){
        alert('error',"This Email is not verified!");       
      }
      else if(this.responseText == 'inactive'){
        alert('error',"Account Inactive! Contact admin");       
      }
      else if(this.responseText == 'invalid_password'){
        alert('error',"Invalid password");       
      }     
      else {
        let fileurl = window.location.href.split('/').pop().split('?').shift();
        if(fileurl == 'room_details.php') {
        window.location = window.location.href;
        }
        else
        {
          window.location = window.location.pathname;
        }
      }
    }
    xhr.send(data);
  });


    let forgot_form = document.getElementById('forgot-form');
    forgot_form.addEventListener('submit',(e)=> {
    e.preventDefault();

    let data = new FormData();
    data.append('email',forgot_form.elements['email'].value);
    data.append('forgot_pass','');


    var myModal = document.getElementById('forgotModal');
    var modal = bootstrap.Modal.getInstance(myModal);
    modal.hide();

    let xhr = new XMLHttpRequest();
    xhr.open("POST","user_ajax/login_register.php",true);

    xhr.onload = function() {
      if(this.responseText == 'inv_email') {
        alert('error',"Invalid Email");
      }
      else if(this.responseText == 'not_verified'){
        alert('error',"This Email is not verified!");       
      }
      else if(this.responseText == 'inactive'){
        alert('error',"Account Inactive! Contact admin");       
      }
      else if(this.responseText == 'mail_failed'){
        alert('error',"Cannot Send mail");       
      }     
      else if(this.responseText == 'upd_failed'){
        alert('error',"Account Recovery Failed");       
      }     
      else {
        alert('success',"Reset link sent to email!");
        forgot_form.reset();       
      }
    }
    xhr.send(data);
  });


  function checkLogintoBook(status,room_id) {
    if(status) {
      window.location.href = 'confirm_booking.php?id='+room_id;
    }
    else {
      alert('error','Please Login to book room!');
    }

  }


  setActive();
</script>