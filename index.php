<?php  session_start(); ?>
<?php require_once('includes/db.php'); ?>
<?php include("includes/header.php"); 
if(isset($_SESSION["captchainvalid"])){
   echo '<h5 class="alert alert-warning">Invalid captcha.</h5>';
   unset($_SESSION["captchainvalid"]);
}


   ?>
<style>

   @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

   /* .p{
         font-family: "Poppins", sans-serif;

   } */


/* Use Font Awesome for old icon classes */
[class^="icon-"]:before,
[class*=" icon-"]:before {
  font-family: "Font Awesome 5 Free";
   font-family: "Font Awesome 5 Brands";
  font-weight: 900;
  display: inline-block;
  font-style: normal;
  margin-right: 2px;
}

/* Map icon-pencil to Font Awesome's pencil-alt */
.icon-pencil:before {
    font-family: "Font Awesome 5 Free"; /* This is important */
  font-weight: 900; /* Solid style */
  content: "\f303"; /* fa-pencil-alt */
}
.icon-phone:before {
    font-family: "Font Awesome 5 Free"; /* This is important */
  font-weight: 900; 
  content: "\f095";
  transform: rotate(0deg); /* fa-phone */
}

.icon-envelope:before {
  font-family: "Font Awesome 5 Free";
  font-weight: 900;
  content: "\f0e0"; /* envelope */
}

.icon-inr:before {
  font-family: "Font Awesome 5 Free";
  font-weight: 900;
  content: "\f156"; /* rupee-sign */
}

.icon-angle-down:before {
  font-family: "Font Awesome 5 Free";
  font-weight: 900;
  content: "\f107"; /* angle-down */
}

/* [class^="icon-"]:before,
[class*=" icon-"]:before {
  font-family: "Font Awesome 5 Brands"; /* for social icons */
  /* font-weight: 400;
  font-style: normal;
  display: inline-block;
} */ 
.icon-facebook:before {
  content: "\f09a"; /* fa-facebook-f */
}

.icon-linkedin:before {
  content: "\f0e1"; /* fa-linkedin-in */
}

.icon-youtube:before {
  content: "\f167"; /* fa-youtube */
}

.icon-instagram:before {
  content: "\f16d"; /* fa-instagram */
}

.icon-user:before {
  font-family: "Font Awesome 5 Free"; /* fa-user is not a brand */
  font-weight: 900;
  content: "\f007";
}

.wrapsemibox{
   width: 100vw;
   background: white;
}

p {
    text-align: justify;
    font-size: 16px !important;
        font-family: "Poppins", sans-serif;

}

.tab_img {
    border-radius: 50%; 
    width: 100%;
    /* height: 220px; */
   margin-left: 5rem;
}

#more {
    display: none;
}

#myVideo {
    width: 70%;
    margin-left: 15%;
}

#videodiv {
    background: #008eff;
    width: 100%;
}

.tab-content p {
    text-align: center;
}

.tab-content {
    text-align: center;
    border-top:none
}

.nav-tabs>li {
    width: 25% !important;
}

.tab_img {
    width: 11vw;
    /* height: 180px; */
    max-height: 216px;

}

.iframe_div {
    height: 450px;
    width: 100%;
    background: linear-gradient(-180deg, rgb(19, 169, 111) 0%, rgb(58, 140, 184) 94%) left top / auto repeat padding-box;
}

iframe {
    overflow: hidden;
}

.text-center {
    text-align: center;
}

.text-justify {
    text-align: justify;
}

.tab_heading {
    text-transform: capitalize;
    font-size: 16px;
    font-weight: 600;   
}


.image-list-small li a {
   background-position: center;
}


@media only screen and (max-width: 600px) {
    h3 {
        font-size: 16px;
    }
    p {
    /* text-align: center;
    */
    font-size: 15px !important;
    }
    .virtual_assistant {
        display: none;
    }
    .tab_img {
        border-radius: 50%;
        width: 40px;
        height: 40px;
        margin-left: 1rem;
    }

    #myVideo {
        width: 70%;
        margin-left: 15%;
        margin-top: 140px;
    }
    #videodiv {
        background: #008eff;
        width: 100%;
        height: 330px;
    }
    .list_carousel li {
        width: 200px!important;
    }
    .iframe_div {
        margin-top: 12px;
        height: 320px;
    }
    iframe {
        overflow: hidden!important;
    }
    .tab_img {
        width: 50px;
        height: 64px;
    }
    .tab_heading {
        text-transform: capitalize;
        font-size: 11px;
        font-weight: 600;
    }
    .intro-note p{
        line-height:1.5em;
    }
    
    .image-list-small .details h3{
        font-size:16px !important;
    }
}

.grid-section {
  width: 80%;
  height: auto;
  text-align: center;
  position: relative;
  margin: 0 auto;
}

@media screen and (min-width: 1280px) {
  .grid-section {
    width: 1010px;
  }
}
@media screen and (max-width: 853px) {
  .grid-section {
    width: 90%;
  }
}
@media screen and (max-width: 640px) {
  .grid-section {
    width: 100%;
  }
}
/* Blog Card */
.blog-card {
  width: calc(96.5% / 4);
  height: 250px;
  background: #fff;
  display: inline-block;
  margin: 4px 2px;
  vertical-align: top;
  cursor: pointer;
}
.blog-card:hover {
  box-shadow: 0 4px 7px 0 rgba(0, 0, 0, 0.1);
}
.blog-card__image {
  width: 100%;
  height: 150px;
  margin: 0;
}
.blog-card__image img {
  width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    object-fit: cover;
}

@media (max-width: 991px) {
    .nav-tabs li a {
        color: #444;
        background: #F8F8F8;
        font-weight: 300;
        font-size: 12px;
        padding: 10px 0px;}}

@media screen and (max-width: 1275px) {
  .blog-card {
    width: calc(95% / 4);
  }
}
@media screen and (max-width: 768px) {
  .blog-card {
    width: calc(96% / 3);
  }
}
@media screen and (max-width: 533px) {
  .blog-card {
    width: calc(96% / 2);
  }
}
@media screen and (max-width: 360px) {
  .blog-card {
    width: 98%;
  }
}
.blog-card__title {
  width: 100%;
  height: 40px;
}
.blog-card__title p {
  margin: 8px 5px;
  text-align: left;
  color: #9C9C9C;
  font-size: 12px !important;
  font-weight: 600;
  line-height: 1.5rem;
}
.blog-card hr {
  width: 95%;
  border-top: 1px solid #EDEDED;
  margin-top: 20px;
}
.blog-card__details {
  width: 100%;
  height: 40px;
  position: relative;
  margin-top: 12px;
  bottom: 0;
  padding: 0 5px;
  display: block;
}
.blog-card__details--time, .blog-card__details--like, .blog-card__details--view {
  float: left;
  font-size: 0.75em;
  margin-top: 11px;
  color: #C0C0C0;
}
.blog-card__details--view {
  float: right;
}
.blog-card__details--like {
  float: right;
  margin-left: 9px;
}
.blog-card__details--like i:hover {
  color: #1382C1;
}

  .image-list-small {
                     margin: 0 auto;
                     text-align: center;
                     max-width: 100%;
                     padding: 0;
                     }
                     .image-list-small li {
                     display: inline-block;
                     width: 200px;
                     margin: 0 30px 30px;
                     }
                     /* Photo */
                     .image-list-small li > a {
                     display: block;
                     text-decoration: none;
                     background-size: contain;
                     background-repeat: no-repeat;
                     height: 150px;
                     margin: 15px 0px;
                     padding: 0;
                     /*border: 2px solid #d0d0d0;*/
                     /*outline: 1px solid #d0d0d0;
                     box-shadow: 0 2px 1px #DDD;*/
                     }
                     .image-list-small .details {
                     margin-top: 13px;
                     }
                     /* Title */
                     .image-list-small .details h3 {
                     display: block;
                     margin: 0 0 3px 0;
                     white-space: nowrap;
                     /*  overflow: hidden;
                     text-overflow: ellipsis;*/
                     font-weight: 300;
                     color: #1e2331;
                     font-size:15px;
                     }
                     .image-list-small .details:hover h3{
                     transform: scale(1.1);
                     transition: all .2s ease-in-out;
                     }
                     .image-list-small li:hover a{
                     transform: scale(1.1);
                     transition: all .2s ease-in-out;
                     }
                     .image-list-small .details h3 a {
                     color: #1e2331;
                     text-decoration: none;
                     font-size: 16px;
                     }
                     .image-list-small .details .image-author {
                     display: block;
                     color: #717171;
                     font-weight: normal;
                     margin: 0;
                     }
                     
.section-title h2 {
   text-align: center;
   font-weight: 600;
   text-transform: uppercase;
   padding-bottom: 6px;
   color: #000;
   letter-spacing: 0.3px;
   padding: 0;
   }
.section-title::after {
   content: "";
   height: 3px;
   background: #fbb900;
   width: 80px;
   position: absolute;
   left: 0;
   right: 0;
   margin: auto;
   }


@media (max-width:786px) {
     .image-list-small .details h3 {
    
    margin: 0 48px 3px 0;
     
}


.image-list-small li a {
    background-position: initial;
}
}
   
/**************** BX-SLIDER     ****************/
   /*section.client {
   padding:4em 0em;
   background-color: #fff;
   }
   section.client .section-title {
   margin-bottom: 6em;
   }
   .bx-controls {
   position: relative;
   }
   .bx-wrapper .bx-pager {
   text-align: center;
   padding-top: 30px;
   }
   .bx-wrapper .bx-pager .bx-pager-item, .bx-wrapper .bx-controls-auto .bx-controls-auto-item {
   display: inline-block;
   *zoom: 1;
   *display: inline;
   }
   .bx-wrapper .bx-pager.bx-default-pager a {
   background: #666;
   text-indent: -9999px;
   display: block;
   width: 10px;
   height: 10px;
   margin: 0 5px;
   outline: 0;
   -moz-border-radius: 5px;
   -webkit-border-radius: 5px;
   border-radius: 5px;
   }*/
   /* body {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
    height: 300px;
   } */

.slider-container {

    display: flex;
    align-items: center;
    position: relative;
}

.slider {
    height: auto;
    margin: auto;
    overflow: hidden;
    position: relative;
    width: 90vw;
    max-width: 1000px;
}

.slider .slide-track1, .slider .slide-track2 {
    display: flex;
    width: calc(100% * 2);
}

.slider .slide-track2 {
    margin-top: 10px;
}

.slider .slide {
    flex: 0 0 calc(100% / 7);
    height: auto;
    width: auto;
}

@media (max-width: 768px) {
    .slider .slide {
        flex: 0 0 calc(100% / 4);
    }
}

@media (max-width: 480px) {
    .slider .slide {
        flex: 0 0 calc(100% / 2);
    }
}

.nav-button {  
    background-color: #1177d1;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 3rem;
    height: 50px;
    width: 50px;
    z-index: 1;
    border-radius: 100%;
}

.left-button {
    position: absolute;
    left: 10px;
}

.right-button {
    position: absolute;
    right: 10px;
}

   
 .grid {
   display: grid;
   grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
   grid-gap: 20px;
   align-items: stretch;
   }
   .grid > article {
   border: 1px solid #ccc;
   box-shadow: 2px 2px 6px 0px rgba(0, 0, 0, 0.3);
   }
   .grid > article img {
   max-width: 100%;
   }
  .grid .text {
   padding-top: 0px;
   padding-left: 15px;
   padding-right: 15px;
   padding-bottom: 15px;
   }

   /**************** BX-SLIDER 2****************/

/*  
 .service-title h4 {
   position: relative;
   display: inline-block;
   }
   .service-icon {
   position: relative;
   }
   .service-title p {
   padding: 0 190px;
   margin-bottom: 10px;
   }
   .about-info-text h2 {
   margin-bottom: 23px;
   text-transform: capitalize;
   font-weight: 700;
   line-height: .9;
   }
   .about-info-text p {
   padding: 0 100px;
   font-size: 18px;
   margin-bottom: 26px;
   position: relative;
   }
   .about-content p {
   margin-bottom: 0;
   }
   .about-info-text a {
   margin-bottom: 20px;
   position: relative;
   }
   .service-icon i {
   font-size: 40px;
   color: #e8bc00;
   margin-bottom: 20px;
   display: inline-block;
   }
   .service-wrap {
   border: 1px solid #e6e6e6;
   padding: 50px 30px;
   position: relative;
   }
   .service-wrap p{
   position: relative;
   }
   .service-wrap:hover {
   background-image: url(https://i.ibb.co/mykzQks/services1.jpg);
   background-size: cover;
   background-position: center center;
   background-attachment: local;
   transition: all .5s;
   }
   .service-wrap:hover:before {
   background: rgba(0, 0, 0, 0.2901960784313726);
   position: absolute;
   height: 100%;
   width: 100%;
   left: 0px;
   content: "";
   top: 0;
   opacity: 1;
   }
   h4:hover{
   color: #fff;
   transform: scale(1.1);
   transition: all .2s ease-in-out;
   }
   .service-icon:hover img{
   transform: scale(1.1);
   transition: all .2s ease-in-out;
   }
   .service-wrap h4 {
   font-weight: 400;
   color: #1e2331;
   margin-bottom: 17px;
   font-size: 17px;
   text-transform: capitalize;
   position: relative;
   }
   .service-wrap a {
   font-size: 14px;
   font-weight: 600;
   position: relative;
   }*/
   
   /* === Common Carousel Slide Layout === */
/* Layout basics */
/* === Carousel Container === */
 .carousel-container {
      position: relative;
      width: 100%;
      overflow: hidden;
      background-color: #fff;
    }

    .carousel-wrapper {
      position: relative;
      width: 100%;
      height: 61vh;
    }

    .carousel-slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      padding: 20px 40px;
      opacity: 0;
      visibility: hidden;
      z-index: 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: opacity 0.6s ease, visibility 0.6s ease;
    }

    .carousel-slide.active {
      opacity: 1;
      visibility: visible;
      z-index: 1;
    }

    .slide-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
    }

    .slide-content.left {
      flex-direction: row;
    }

    .slide-content.right {
      flex-direction: row-reverse;
    }

    .slide-text {
      width: 50%;
      z-index: 2;
    
    }

    .slide-image {
      width: 45%;
      display: flex;
      justify-content: center;
      z-index: 2;
    }

    .slide-image img {
      max-width: 133%;
      height: auto;
    }

    h2 {
      font-size: 42px;
      margin-bottom: 20px;
      line-height: 0.4;
    }

    .blue {
      color: #2690ed;
      font-weight: bold;
    }

    .dark {
color: #878787;
      font-weight: 600;
    }

    .red {
      color: #e74c3c;
      font-weight: bold;
    }

    .slide-text p,
    .slide-text ul {
      font-size: 16px; 
    margin-bottom: 28px;
    line-height: 1.3;
    /* padding-right: 140px; */
    }
    .slide-text h3 span.dark {font-size: 34px;}

    .features-list {
      list-style: none;
      padding-left: 20px;
      margin: 0 0 30px 0;
    }

    .features-list li::before {
      content: '• ';
      color: #1177d1;
      font-weight: bold;
    }

    .explore-container.orange {
     background: url('assets/img/home/orange.png') no-repeat;
    /* background-size: contain; */
    padding: 25px 25px 20px 71px;
    border-radius: 0 100px 100px 0;
    display: inline-block;
    margin-left: -40px;
    }

    .explore-container.green {
    background: url('assets/img/home/green.png') no-repeat;
    background-size:cover;
    padding: 25px 71px 20px 25px;
    border-radius: 100px 0 0 100px;
    display: inline-block;

    position: absolute;
    right: -40px;   /* mirror orange negative offset */
    top: 80%;       /* exact vertical center */
    transform: translateY(-50%);
}

.fixed-knowx {
    /* position: fixed;   makes it stay in place */
    top: 120px;         /* distance from top of screen */
    right: 150px;  }

    .explore-btn {
      background-color: white;
    color: #333;
    border: none;
    padding: 5px 20px;
    border-radius: 30px;
    font-size: 15px;
    cursor: pointer;
    font-weight: 600;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    margin-top: 8px;
}
    

    .green-slide::before,
    .orange-slide::before {
      content: '';
      position: absolute;
      top: 0;
      width: 45%;
      height: 100%;
      background-size: cover;
      background-repeat: no-repeat;
      z-index: 0;
    }

    .green-slide::before {
      left: 0;
      background-image: url('assets/img/home/green-blob.png');
      border-top-right-radius: 300px;
      border-bottom-right-radius: 300px;
    }

    .orange-slide::before {
      right: 0;
      background-image: url('assets/img/home/orange-blob.png');
      border-top-left-radius: 300px;
      border-bottom-left-radius: 300px;
    }

    .carousel-dots {
      display: flex;
      justify-content: center;
      margin: 50px 0 0;
      z-index: 3;
      position: relative;
    }

    .dot {
      width: 12px;
      height: 12px;
      border: 1px solid #1177d1;
      border-radius: 50%;
      margin: 0 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .dot.active {
      background-color: #1177d1;
    }

    @media (max-width: 768px) {
      .carousel-slide {
        flex-direction: column;
        padding: 40px 20px;
        text-align: center;
      }

      .slide-content {
        flex-direction: column !important;
      }

      .slide-text,
      .slide-image {
        width: 100%;
        text-align: center;
        margin: 0;
      }

      .explore-container.orange,
      .explore-container.green {
        margin: 0 auto;
      }

      .green-slide::before,
      .orange-slide::before {
        display: none;
      }
    }
@media (max-width: 768px) {
  .fixed-knowx {
    width: 90%;
    right: 5%;
    top: 5%;
    margin-right: 0 !important;
  }


}
.features-list {
  list-style: none;
  padding: 0;
  margin: 10px 0 0 19rem;
  text-align: left;
  display: flex;
  flex-direction: column; /* Default: desktop one-column */
  gap: 3px;
}

/* Make list items look neat */
.features-list li {
  font-size: 16px;
  line-height: 1.5;
  position: relative;
  padding-left: 20px;
}

/* Add a custom bullet */
.features-list li::before {
  content: "•";
  position: absolute;
  left: 0;
  color: #3584fc; /* your theme color */
}

/* Mobile two-column layout */
@media (max-width: 768px) {
   .features-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0px 7px;
    justify-content: center;   /* ✅ Center the grid */
    max-width: 500px;          /* ✅ Prevent columns from going too wide */
    margin: 0 auto;            /* ✅ Keep it centered */
  }

   .site {
   margin-top: 0px!important;
}
}

/* Desktop (default big screens) */
.carousel-slide h2 {
  font-size: 5rem;
  /* margin-left: 150px; */
  text-align: left;
  font-family: "Poppins", sans-serif;
}
.carousel-slide .ai-powered{
    margin-left: 189px;
}
.carousel-slide .learning-solution{
    margin-left: 189px;
}

.carousel-slide h3 {
  font-size: 4rem;
  /* margin-left: 140px; */
  text-align: left;
  font-family: 'Playfair Display', serif;
}
@media (max-width: 992px) {
    .read-more {
        display: block;
    }
    
}

/* Tablet screens */
@media (max-width: 991px) {
  .carousel-slide h2 {
    font-size: 3rem;
    margin-left: 40px;
    /* text-align: center; */
  }
  .carousel-slide h3 {
    font-size: 2.5rem;
    margin-left: 40px;
    /* text-align: center; */
  }
}


@media (min-width: 821px) and (max-width: 1183px){
   .clientsLogo{
      margin-left: 10rem;
      padding:0;
   }
}

@media (min-width: 992px) {
    .bottomspace30{
      margin-left:30px;
   }
   .information{
          padding-right: 35px;
    padding-left: 20px;
   }
}

@media (min-width: 769px) and (max-width: 1024px){
   .slide-content{
      margin-top: 9rem;

   }
    .green{
       margin-top:7rem !important;
   }
   .slide-image{
      margin-top:-10rem;
      margin-right: -40px;
   }
   .knowx{
      margin-top:0;
      margin-left: -4rem;
   }

   .second{
      margin-left: -4rem;
   }
   .carousel-wrapper{
      height: 37vh;
   }
   .slide-text{
      margin-right: 10rem;
   }
   .fixed-knowx{
              margin-right: -38px !important;
        max-width: 33vw;
   }
   .four-slide{
      margin-right: 0;
   }
}

/* Mobile screens */
@media (max-width: 768px) {
  .carousel-slide h2 {
    font-size: 4rem;
    margin-left: 0;
    text-align: center;
    margin-left: 0 !important;
  }
  .carousel-slide h3 {
    font-size: 1.5rem;
    margin-left: 0;
    text-align: center;
            margin-left: 0 !important;
  }
}



  @media (max-width: 768px) {
  .carousel-wrapper {
    position: relative;
    width: 100%;
    height: 580px; /* important for visibility */
    margin-top:-65px;
  }

  .carousel-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    opacity: 0;
    visibility: hidden;
    z-index: 0;
    padding: 40px 20px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: opacity 0.6s ease, visibility 0.6s ease;
  }

  .carousel-slide.active {
    opacity: 1;
    visibility: visible;
    z-index: 1;
  }

  .text-content,
  .slide-text {
    width: 100% !important;
    /* margin: 0 auto; */
    margin-top: 80px;
  }

  .image-content,
  .slide-image {
    width: 100%;
    margin-top: 55px;
    display: flex;
    justify-content: center;
    margin-left: 75px; 
  }

  .image-content img,
  .slide-image img {
          width: 100%;
        max-width: 364px;
        height: auto;
        /* border-radius: 20px; */
        margin-left: 102px;
        margin-right: 250px;
  }

   .slide-text h3 span.dark {

      font-size: 34px ;
      /* margin-left: 93px !important; */
   }

  /* Hide explore buttons and background blobs */
  .explore-container,
  .explore-btn,
  .green-slide::before,
  .orange-slide::before {
    display: none !important;
  }

  .carousel-dots {
    margin-top: 0px;
    z-index: 10;
    position: relative;
  }
  .slide-text p{
   padding-right: 0px !important;
   text-align: center;
  }
  .ai-powered {
   text-align: center;
   margin-left: -188px;
   /* font-size: 20px !important; */
  }
  .learning-solution{
    text-align: center;
   margin-left: -20rem;

  }
  .AI-Content{

 margin-left: -192px;

  }
  .AI-Knowledge{

 margin-left: -192px;
 
  }

  .AI-Tutor{
   margin-top: -40px;
  }

.red{
   margin-left: -137px;
}
.paragraph{
   margin-left: 0px !important;
   text-align: center !important;
}
.courses{
   /* margin-left: 205px; */


}
.lms{
font-size: 30px !important;
/* margin-left: 79px; */
}

.lmss{
   /* margin-right: 95px; */
   font-size: 30px !important;
}
.e-learning{
   /* margin-right: 14px; */
}
.clientsLogo {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px; /* space between icons */ 
}

.clientsLogo img {
    width: 60px; /* fixed width for mobile */
    height: auto;
    margin: 0; /* remove inline spacing */
}

@media (min-width: 768px) {
    .clientsLogo img {
        width: 14%; /* original size for desktop */
        padding: 0px;
    }
}

  }

@media (max-width: 820px){
   .clientsLogo {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px; /* space between icons */ 
   }
}

.four-slide{
   width: 40%;
}

/* Make iframe responsive */
.iframe_banner {
  width: 100%;
  height: auto;
  aspect-ratio: 16 / 9; /* Keeps proportional height */
  display: block;
}

/* Responsive adjustments for small devices */
@media (max-width: 767px) {
  .top_content .col-md-4,
  .top_content .col-md-8 {
    flex: 0 0 100%;
    max-width: 100%;
    width: 100%;
    display: block;
  }

  /* Reduce iframe height to fit mobile */
  .iframe_banner {
    height: 220px !important; /* Adjust this for your layout */
  }

  /* Ensure animation doesn’t hide content */
  .animated,
  .fadeInRightNow,
  .notransition {
    opacity: 1 !important;
    transform: none !important;
  }

  /* Adjust spacing */
  .top_content .btn {
    float: none !important;
    display: inline-block !important;
    margin-top: 15px;
  }
}
/* Tablet view (768px–1024px) */
@media (max-width: 1024px) {
  .top_content .col-md-4,
  .top_content .col-md-8 {
    flex: 0 0 100%;
    max-width: 100%;
    width: 100%;
    display: block;
  }

  /* Adjust iframe for tablets */
  .iframe_banner {
    height: 350px !important; /* You can tweak this */
  }

  /* Make sure brochure button stays visible */
  .top_content .btn {
    float: none !important;
    display: inline-block !important;
    margin-top: 20px !important;
  }

  /* Reset animation hiding issues */
  .animated,
  .fadeInRightNow,
  .fadeInLeftNow,
  .notransition {
    opacity: 1 !important;
    transform: none !important;
  }
}

.iframe_banner,
.iframe_banner iframe,
.col-md-8.animated,
.col-md-8.animated:before,
.col-md-8.animated:after {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
}
.clientsLogo img {
  display: inline-block !important;
  width: 14% ;
  max-width: none !important;
  vertical-align: middle;
}
@media (max-width: 1024px){
#flowchart-root{
  display: none;
}}

@media (max-width: 1024px){
.chart{
  display: block !important;
}}

@media only screen and (max-width: 600px) {
.first{
   margin-left: 4.5rem;
}
.second{
   margin-left: .5rem;
   margin-top: -2rem;
}

.blog-card__title p{
   margin-top:25px;
}
}


  .slider {
      width: 100%;
      background: #f8f9fa;
      padding: 3rem 0;
      overflow: hidden;
      position: relative;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    /* track holds the sliding content */
    .slide-track {
      display: flex;
      gap: 2.5rem;
      width: max-content;
      animation: scrollLineByLine 40s linear infinite;
    }

    /* each logo slide */
    .slide {
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: transparent;
      padding: 0.5rem;
      transition: filter 0.2s ease;
    }

    .slide img {
      width: 110px;
      height: 80px;
      object-fit: contain;
      filter: brightness(0) invert(0.3);
      transition: transform 0.2s, filter 0.2s;
      display: block;
    }

    /* optional subtle hover effect (doesn't break auto-scroll) */
    .slide:hover img {
      filter: brightness(0) invert(0.1);
      transform: scale(1.03);
    }

    /* KEYFRAME ANIMATION: moves the ENTIRE track from its start position to exactly half its width,
       creating a seamless line-by-line infinite loop (no jumps, just continuous flow) */
    @keyframes scrollLineByLine {
      0% {
        transform: translateX(0);
      }
      100% {
        /* we move left by exactly half the track width because we duplicated logos,
           so seamless reset happens without glitching */
        transform: translateX(-50%);
      }
    }

    /* make responsive on very small screens – logos scale nicely */
    @media (max-width: 640px) {
      .slide img {
        width: 75px;
        height: 60px;
      }
      .slide-track {
        gap: 1.5rem;
      }
      .slider {
        padding: 2rem 0;
      }
    }

    @media (max-width: 480px) {
      .slide img {
        width: 65px;
        height: 50px;
      }
      .slide-track {
        gap: 1.2rem;
      }

      
    }

 .marquee-wrapper {
            position: relative;
            width: 100%;
            overflow-x: hidden;
            border-radius: 15px;
            padding: 20px 0;
        }

        /* Right-to-Left Slider (Marquee Style) */
        .slider-track {
            display: flex;
            gap: 25px;
            animation: scrollRightToLeft 0s linear infinite;
            width: fit-content;
        }

        /* Pause on hover */
        .marquee-wrapper:hover .slider-track {
            animation-play-state: paused;
        }

        /* Individual Slide Card */
        .slide-item {
            flex-shrink: 0;
            height:130px;
            width: 260px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0s ease, 0.3s ease;
            cursor: pointer;
        }
        
         

        .slide-item img {
            min-width: 150px;
            min-height: 120px;
            object-fit: cover;
            display: block;
        }

        .slide-caption {
            padding: 15px;
            text-align: center;
        }

        .slide-caption h3 {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .slide-caption p {
            font-size: 0.85rem;
            color: #666;
        }

        /* Animation: Right to Left movement */
        @keyframes scrollRightToLeft {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .wowmenu.tiny {
    
    padding-top: 14px;
     
    max-height: 70px !important;
}

#tinynav2{
   display: none;
}


.brush-section {
    margin-top: 3rem !important;
    width: 80%;
    padding: 16px 0;
    background-image: url('assets/images/brush.png');
    background-repeat: no-repeat;
    background-size: 100% 100%;  
    text-align: center;
}


.brush-text {
    font-weight: 600;
    font-family: "Poppins", sans-serif;
    color: white;
    text-align: center;
    display: inline-block;
    background-image: url('/assets/images/brush.png');  
    background-size: 100% 100%;
    background-repeat: no-repeat;
    background-position: center;
}

/* ----- Mobile (up to 480px) ----- */
@media (max-width: 480px) {
    .brush-text {
        font-size: 12px;
        padding: 0px 32px;
        background-size: 100% 100%;
    }
}

/* ----- Tablet (481px - 768px) ----- */
@media (min-width: 481px) and (max-width: 768px) {
    .brush-text {
        font-size: 15px;
        padding: 10px 16px;
    }
}

/* ----- Desktop (769px and above) ----- */
@media (min-width: 769px) {
    .brush-text {
        font-size: 20px;
        /* padding: 14px 22px; */
    }
}


element.style {
}
@media only screen and (max-width: 600px) {
    .second {
        margin-left: -.5rem;
    }

        .first {
        margin-left: -.5rem;
    }
}


@media only screen and (max-width: 600px) {
    .blog-card__title p {
        margin-top: 32px !important;
    }

    .image_chart{
      display: none;
    }

    .sentence{
      display: none;
    }
     
}


@media (min-width:600px) {
   .brush-section{
      display: none;
   }
}


 /* Fix alignment for service tabs (no !important) */
.service-tab-item {
    width: 25% !important; /* keep the 25% width, but we'll use a more specific selector later */
    text-align: center;
}

/* Make the link a flex column */
.service-tab-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    min-height: 110px;
    padding: 10px 5px;
    background: transparent;
    border: none;
}

/* Style the image inside the link */
.service-tab-link .tab_img {
    height: auto;
    margin: 0 auto 6px auto;
    border-radius: 0;
    object-fit: contain;
    display: block;
}

/* Override any inline style that adds margin-bottom */
.service-tab-link .tab_img[style*="margin-bottom"] {
    margin-bottom: 6px;
}

/* Style the text */
.service-tab-link .tab_heading {
    display: block;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.3;
    margin: 0;
}

/* Hide the <br> inside the link to avoid extra space */
.service-tab-link br {
    display: none;
}

/* Remove conflicting global styles for .tab_img (they will be overridden by the class above) */
.tab_img {
    margin-left: 0;
    width: revert-rule;
}

/* Mobile */
@media only screen and (max-width: 600px) {
    .service-tab-link .tab_img {
        width: 45px;
        max-width: 45px;
        margin-bottom: 4px;
    }
    .service-tab-link .tab_heading {
        font-size: 11px;
    }
    .service-tab-link {
        min-height: 90px;
        padding: 5px 2px;
    }
}


 

</style>
<!-- /nav end-->

<!-- /.wrapsemibox start-->
<div class="wrapsemibox" style="margin-top:0px; background:white;">
<div class="semiboxshadow1 text-center">
    <img src="assets/img/shp.png" class="img-responsive" alt="header background">
</div>
 <!-- PROJECT SLIDER
================================================== -->
 <div class="carousel-container">
  <div class="carousel-wrapper" id="carouselWrapper">

    <!-- Slide 1 -->
    <div class="carousel-slide orange-slide active" style="padding: 20px 40px;">
      <div class="slide-content left">
        <div class="slide-text">
          <h2 class="e-learning"><span class="blue" style="font-size: 4rem;font-family: 'Playfair Display', serif; line-height: 0.1; ">e-Learning</span> <h3 class="courses"> <span style="font-size: 40px; font-family: 'Playfair Display', serif;" class="dark">Courses</span></h2>
          <p style="padding-right: 213px; margin-top:8px;">A new interactive way to engage your learner in e-Learning Courses with Dynamic Pixel. Learn Anything, Anywhere and Anytime.</p>
          <div class="explore-container orange" ><button class="explore-btn" onclick="window.location.href='https://www.dynamicpixel.co.in/elearning-courses.php'">Explore more</button></div>
        </div>
        <div class="slide-image">
          <img src="assets/img/home/E-Learning-Courses.png" alt="eLearning" style="margin-right: 117px;">
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-slide green-slide">
      <div class="slide-content right">
        
        <div class="slide-text" style=" width: 55%;">
          <h2 class="ai-powered"><span class="blue" style="text-align: left;  font-family: 'Playfair Display', serif; font-size: 5rem;">HACC Gen</span> <h3 class="learning-solution"> <span class="dark" style="text-align: left; font-size: 22px;  font-family: 'Playfair Display', serif;">Human AI Collaborative Content Generator</span></h2>
           <ul class="features-list"> <!-- style="text-align: left; margin-left: 167px; margin-top: 20px;"> -->

           <li>Generate Text Content</li>
    <li>Generate Avatar videos</li>
    <li>Generate Audio/Images</li>
    <li>Translate Content (Multilingual Support)</li>
    <li>Generate Quizzes</li>
    <li>Generate Structured Courses in Moodle</li>
    
          </ul>
           <div class="explore-container green"><button class="explore-btn" onclick="window.location.href='https://www.dynamicpixel.co.in/ai-services.php'">Explore more</button></div>
        </div>
        <div class="slide-image second">      
          <img src="assets/img/haccgen_home.png" alt="Knowx Box LMS" style="margin-left: 110px;">
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-slide orange-slide">
      <div class="slide-content left">
        <div class="slide-text">
          <h2 class="lmss"><span class="blue" style="font-size: 5rem; font-family: 'Playfair Display', serif; ">Learning </span> <h3 class="lms" style="font-size: 44px;"> <span class="dark" style="  font-family: 'Playfair Display', serif;">Management System</span></h2>
          <p style="padding-right: 270px; margin-top:8px;">Our Open Source Moodle LMS System enables businesses to achieve their educational and workplace training needs.</p>
          <div class="explore-container orange"><button class="explore-btn" onclick="window.location.href='https://www.dynamicpixel.co.in/lms.php'">Explore more</button></div>
        </div>
        <div class="slide-image">
          <img src="assets/img/home/moodle.png" alt="LMS Dashboard" style="margin-right: 129px;">
        </div>
      </div>
    </div>

    <!-- Slide 4 -->
    <div class="carousel-slide green-slide">
      <div class="slide-content right">
         <!-- <img src="assets/img/site.png" alt="Knowx Box" class= "fixed-knowx" /> -->
        <div class="slide-text four-slide" >
     <!-- <img src="assets/img/sale.png" alt="Knowx Box" class= "site" style="width: 78%;
    margin-top: -17vw;
    margin-left: 12rem;" /> -->
          <img src="assets/img/home/knowx_box.png" alt="Knowx Box" class= "fixed-knowx" style="margin-right: 100px; margin-bottom: 0px; " />
     
          <p class="paragraph" style=" margin-left: 10px; margin-bottom: 50px">AI Powered Learning Management System &<br>Off-the-Shelf Library of Behavioural Training Courses.</p>
          <div class="explore-container green"><button class="explore-btn" onclick="window.location.href='https://knowxbox.com/'">Explore more</button></div>
        </div>
        <div class="slide-image knowx">
          <img src="assets/img/home/lms.png" alt="Knowx Box LMS"  style="margin-left: 110px;">

        </div>
      </div>
      
    </div>
  </div>

  <!-- Dots -->
  <div class="carousel-dots" id="carouselDots">
    <span class="dot active" data-slide="0"></span>
    <span class="dot" data-slide="1"></span>
    <span class="dot" data-slide="2"></span>
    <span class="dot" data-slide="3"></span>
  </div>
</div>

<!-- CAROUSEL
   ================================================== -->

<!--<div id="videodiv">
   <video autoplay muted loop id="myVideo" poster="assets/img/video-bg.jpg" >
       <source src="assets/video/dp.mp4" type="video/mp4">
   </video>
   </div>-->
<!-- /.carousel end-->

<!--<div class="semiboxshadow text-center">
   <img src="assets/img/shp.png" class="img-responsive" alt="header_bg">
   </div>-->
<!-- INTRO NOTE
   ================================================== -->
<section class="intro-note topspace10">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12 text-center">
            <br/>
            <!--<h1>E-Learning Development Company: <span class="colortext">You name it, We do it!</span></h1>-->
            <h1>Best <span class="colortext" style="color: #1177d1">Custom E-Learning</span> Content Development Company</h1>
              <p class="text-center sentence">
               "If there is any solution possible, we have it. If not, we will discover it."
            </p>  
           <!-- <p style="padding-top:15px; margin-top: 30px; font-weight: 500;" class="text-center">Dynamic Pixel Multimedia Solutions specialize in the innovative use of technology. Our main focus is on cost-effective and high-quality custom E-learning content development.
            
            We believe that ultimate purpose of every human life is to learn and transfer that knowledge to others. That’s how we reached from Stone Age to era of Artificial Intelligence. We offer comprehensive E-Learning courses and assessments that enable individuals and enterprise organisations to provide effective training. Our E-Learning courses possess quality content, interactive simulations, graphics and quizzes, making learning interesting and effective.</p> -->
             
         </div>
      </div>
   </div>
</section>

<section class="brush-section" style="max-width: 1250px; margin: 0 auto; margin-top: 0px;">
    <p class="brush-text">
        We believe: “If there is any solution possible, we have it. If not, we will discover it.”
    </p>
</section>
<!-- /.intro-note end-->
<!-- RECENT WORK
   ================================================== -->
<!-- <section class="topspace30 top_content">
   <div class="container-fluid">
      <div class="row bottomspace30">
         <div class="col-md-4 animated fadeInLeftNow notransition">
            <p style="padding-top:15px" class="text-justify">Dynamic Pixel Multimedia Solutions specialize in the innovative use of technology. Our main focus is on cost-effective and high-quality custom E-learning content development.
            
            We believe that ultimate purpose of every human life is to learn and transfer that knowledge to others. That’s how we reached from Stone Age to era of Artificial Intelligence.</p>
             <p  class="text-justify">We offer comprehensive E-Learning courses and assessments that enable individuals and enterprise organisations to provide effective training. Our E-Learning courses possess quality content, interactive simulations, graphics and quizzes, making learning interesting and effective.</p>
         <div style="margin-top: 15px;"> 
             <a href="https://dynamicpixel.co.in/brochure" target="_blank" class="btn btn-primary" style="float:left; text-decoration: none; display: block; background-color: #4285f4"> View our Brochure </a>
             </div>
         </div>
         <div class="col-md-8 animated fadeInRightNow notransition">

<iframe class="iframe_banner"
        width="100%"
        height="533"
        data-src="https://dpmsbucket.s3.ap-south-1.amazonaws.com/samples/dynamic_pixel_web_assets/2022_12_29_OFFLINE_website_banner_laptop_only/index.html"
        loading="lazy"
        style="opacity:0; transition: opacity 0.4s;">
</iframe>         </div>
      </div>
   </div>
</section> -->
<section
  class="image_chart"
  style="
    width: 100vw;
    max-width: 100vw;
    position: relative;
    background: #fff;
  "
>
  <!-- ✅ SINGLE ROOT ONLY -->
  <div
    id="flowchart-root"
    style="
      width: 100vw;
      min-height: 700px;
      position: relative;
      overflow: visible;
    "
  ></div>
 <img class="chart" src="assets/images/chart.png" style="width:100%; height:auto; display: none;" />  
  <!-- Tailwind (preflight disabled)  -->
    <script>
    tailwind.config = {
      corePlugins: {
        preflight: false,
      },
    };
  </script> 

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://d3js.org/d3.v7.min.js"></script>

  <!-- React build -->
   <script type="module" src="flowchart/assets/index-CdvPS_9n.js"></script>  
  </section>  

<!-- <section
  class="brush-section"
  style="max-width: 1250px; margin: 0 auto; margin-top: 40px;"
></section>

<section
  class="brush-section"
  style="max-width: 1250px; margin: 0 auto; margin-top: 40px;"
></section> -->
<!-- ================================================== -->
<!-- Services Tab Section Header Start -->
<section class="intro-note topspace30">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12 text-center">
            <div class="small text-center heading">Services We Provide</div>
            <div class="br-hr type_short">
               <span class="br-hr-h">
               <i class="icon-pencil"></i>
               </span>
            </div>
            <p class="small animated fadeInRightNow notransition text-center topspace20 fadeInRight">
               Dynamic Pixel has the attitude of taking ownership of work which allows the Client's to feel relax towards the projects that were given to us. This kind of attitude help us a lot in gaining the confidence which assures that the Client will give the projects repeatedly.
            </p>
         </div>
      </div>
   </div>
</section>
<!-- Services Tab Section Start -->
<section class="topspace30">
   <div class="container-fluid">
   <div class="row">
      <div class="col-md-12 animated fadeInLeftNow notransition information">
         <div class="tabs">
           <ul class="nav nav-tabs text-center">
   <li class="active service-tab-item" data-id='1'>
      <a href="#1" data-toggle="tab" class="service-tab-link"><img src="assets/img/solutions_img/elearning_solution.png" class="tab_img"/><br/><span class="tab_heading" style="margin-top:11px;">E-learning Solutions</span></a>
   </li>
   <li class="service-tab-item" data-id='2'>
      <a href="#2" data-toggle="tab" class="service-tab-link"><img src="assets/img/solutions_img/lms.png" class="tab_img" style="margin-bottom:10px; object-fit: contain;"/><br/><span class="tab_heading">LMS Solutions</span></a>
   </li>
   <li class="service-tab-item" data-id='3'>
      <a href="#3" data-toggle="tab" class="service-tab-link"><img src="assets/img/solutions_img/2D_animations.png" class="tab_img" style="margin-bottom:10px; object-fit: contain;"/><br/><span class="tab_heading">Animated Videos</span></a>
   </li>
   <li class="service-tab-item" data-id='4'>
      <a href="#4" data-toggle="tab" class="service-tab-link"><img src="assets/img/solutions_img/K-12_solution.png" class="tab_img" style="margin-bottom:10px; object-fit: contain;"/><br/><span class="tab_heading">K12 Solutions</span></a>
   </li>
</ul>
            <div class="tab-content">
               <div class="tab-pane active" id="1">
                  <p>
                     Our e-learning development is highly customized, interactive and simple to use. Our E-learning Development experts create e-Learning courses as per the needs of the client. We create content making use of suitable e-learning technology. With the attitude of an explorer, Dynamic Pixel Multimedia Solutions successfully achieved expertise in almost all the domains of e-learning.                
                  </p>

                  <ul class="image-list-small">
                     <li>
                        <a href="https://www.dynamicpixel.co.in/induction-training.php" style="background-image: url('assets/img/icons/Induction_Training.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/induction-training.php">Induction Training</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/product-explanation.php" style="background-image: url('assets/img/icons/Product_Explanation.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/product-explanation.php">Product Explanation</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/applications-softwares.php" style="background-image: url('assets/img/icons/Apps_Software.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/applications-softwares.php">Application/Softwares</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/animation.php" style="background-image: url('assets/img/icons/Video.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/animation.php">Animated Videos</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/gamebased-learning.php" style="background-image: url('assets/img/icons/e learning solutions/Game_Based_Learning.png'); margin-left: 10px;"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/gamebased-learning.php">Game Based Learning</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/scorm-content.php" style="background-image: url('assets/img/icons/Scorms.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/scorm-content.php">SCORM Content</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/flash-to-html.php" style="background-image: url('assets/img/icons/e learning solutions/flash_to__html.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/flash-to-html.php">Flash to HTML5</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/custom-learning.php" style="background-image: url('assets/img/icons/Custom_Learning.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/custom-learning.php">Custom Learning</a></h3>
                        </div>
                     </li>
                  </ul> 
                  <a href="https://www.dynamicpixel.co.in/elearning-courses.php" class="btn btn-default read-more" style="
    margin-right: 41vw; margin-top: 35px; background-color: #4285f4; color: white;" >Read more</a>
               </div>
               <div class="tab-pane" id="2">
                  <p>We customize Moodle (Most widely used LMS) as per your branding, We host it on AWS / Google Cloud / on your custom domain. We provide technical support for LMS(Moodle). We are certified Moodle Reseller. We promote Moodle's Branded Mobile App and Moodle Workplace mainly.</p>
                  <ul class="image-list-small">
                     
                  <li>
                        <a href="https://www.dynamicpixel.co.in/lms.php" style="background-image: url('assets/img/icons/LMS solutions/moodle_mobile.png'); margin-left: -12px;"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/lms.php" style=" padding-right: 193px; margin-left: 18px;">Moodle Mobile App</a></h3>
                        </div>
                     </li>
                  <li>
                        <a href="https://www.dynamicpixel.co.in/lms.php" style="background-image: url('assets/img/icons/LMS solutions/moodle_lms.png'); width: 300px; margin-left: -42px;"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/lms.php" style="padding-left: 30px; " >Moodle LMS</a></h3>
                        </div>
                     </li>
                     
                  </ul>
                  <a href="https://www.dynamicpixel.co.in/lms.php" class="btn btn-default read-more" style="
    margin-right: 41vw; margin-top: 35px;" >Read more</a>
               </div>
               <div class="tab-pane" id="3">
                  <p>
                    Animated Videos are used extensively in different areas such as education, marketing, advertisements, etc. Animated videos are a rich, cost-effective, easily manageable, engaging and interesting medium with the help of which you can make your content pop out. We are proficient in creating all kinds of animated videos be it - Screencast, Explainer, White board Animation, 2D Character Animation, Info-graphic based Object Animation or any other form.
                  </p>
                  <ul class="image-list-small">
                     <li>
                        <a href="https://www.dynamicpixel.co.in/animation.php" style="background-image: url('assets/img/icons/Animated videos/2D_character__animation.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/animation.php" style=" margin-left: -16px;">2D Character Animation</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/tutorials.php" style="background-image: url('assets/img/icons/Animated videos/screencasts.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/tutorials.php"  style=" margin-left: -9px;">Screencast Animation</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/animation.php" style="background-image: url('assets/img/icons/Animated videos/explainer_videos.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/animation.php">Explainer Animation</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/whiteboard-animation.php" style="background-image: url('assets/img/icons/Animated videos/whiteboards.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/whiteboard-animation.php"  style=" margin-left: -11px;">Whiteboard Animation</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/animation.php" style="background-image: url('assets/img/icons/Animated videos/Infographic_based_object_animations.png'); margin-left: 15px;" ></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/animation.php">Info-Graphic Animation</a></h3>
                        </div>
                     </li>
                  </ul>
                  <a href="https://www.dynamicpixel.co.in/animation.php" class="btn btn-default read-more" style="
    margin-right: 43vw; margin-top: 35px;" >Read more</a>
               </div>
               <div class="tab-pane" id="4">
                  <p>
                     We have developed 5000+ Hours of Animated & Interactive K-12 Content from pre-primary to higher grades for almost all kind of subjects. We understand that a learning experience a student receives during the school years has a profound impact on their future. Dynamic Pixel develops customised K-12 multimedia content for clients where we specially consider the target audience, their age and their surrounding and use pedagogy accordingly and transform ordinary lessons into a fun and engaging learning experience with gaming elements.
                  </p>
                  <ul class="image-list-small">
                     <li>
                        <a href="https://www.dynamicpixel.co.in/animation.php" style="background-image: url('assets/img/icons/K12 solutions/Videos.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/animation.php"  style=" margin-left: -11px;"> Animated Content</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/gamebased-learning.php" style="background-image: url('assets/img/icons/K12 solutions/Learning_Games.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/gamebased-learning.php">Learning Games</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/simulations.php" style="background-image: url('assets/img/icons/K12 solutions/simulations.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/simulations.php" style=" margin-left: -10px;">Simulations</a></h3>
                        </div>
                     </li>
                     <li>
                        <a href="https://www.dynamicpixel.co.in/tutorials.php" style="background-image: url('assets/img/icons/K12 solutions/Tutorial.png');"></a>
                        <div class="details">
                           <h3><a href="https://www.dynamicpixel.co.in/tutorials.php" style=" margin-left: -18px;">Tutorials</a></h3>
                        </div>
                     </li>
                  </ul>
                  <a href="https://www.dynamicpixel.co.in/k-12.php" class="btn btn-default read-more" style="
    margin-right: 43vw; margin-top: 35px;" >Read more</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>




<section class="service-grid pb-5 pt-5 intro-note topspace30" style="background:#F8F8F8;padding-top:40px">
   <div class="container-fluid">
   <div class="row">
      <div class="small text-center heading">Our Content Library</div>
      <div class="br-hr type_short">
         <span class="br-hr-h">
         <i class="icon-pencil" style="background-color: #F8F8F8;"></i>
         </span>
      </div>
   </div>
   <div class="know" style="display:flex; justify-content:center; align-items:center; flex-wrap:wrap">
       
      <div class="col-lg-3 col-md-6 text-center mb-3">
         <a href="https://knowxbox.com" class="service-wrap" target="_blank">
            <div class="service-icon first">
               <img src="assets/img/kb_logo.png" alt="KnowxBox" style="width:237px">
            </div>
            <h4 style="font-size:17px;font-weight:600;color:#1177d1">KnowxBox</h4>
            <p style="font-weight: 300;text-align:center; 2px;font-size: 16px;color:#777">A Library for Behavioural <br/>Training Courses</p>
         </a>
      </div>
      <div class="col-lg-3 col-md-6 text-center">
         <a href="https://kinderspecial.com" class="service-wrap" target="_blank">
            <div class="service-icon second">
               <img src="assets/img/kinder_special_icon.png" alt="KinderSpecial" style="width:200px">
            </div>
            <h4 style="font-size:17px;font-weight:600;color:#1177d1">KinderSpecial</h4>
            <p style="font-weight: 300;text-align:center;;font-size: 16px;color:#777">A Content Library for <br/>Kindergarten Kids</p>
         </a>
      </div>
       
   </div>
</section>
<section class="intro-note topspace30">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12 text-center">
            <div class="small text-center heading">Our Varied Experience</div>
            <div class="br-hr type_short">
               <span class="br-hr-h">
               <i class="icon-pencil"></i>
               </span>
            </div>
         </div>
      </div>
   </div>
</section>

<!--<section class="client">
   <div class="container-fluid">
      <div class="row">
         //<div class="section-title">
            <h2> Nos références clients : </h2>
            </div>//
         <div class="carousel-client">
            <div class="slide"><img src="assets/img/1X/Asset 1-100" style="width:80%; height:auto;"></div>
            <div class="slide"><img src="assets/img/1X/Asset 2-100" style="width:80%; height:auto;"></div>
            <div class="slide"><img src="assets/img/1X/Asset 3-100" style="width:80%; height:auto;"></div>
            <div class="slide"><img src="assets/img/1X/Asset 4-100" style="width:80%; height:auto;"></div>
            <div class="slide"><img src="assets/img/1X/Asset 5-100" style="width:80%; height:auto;"></div>
            <div class="slide"><img src="assets/img/1X/Asset 6-100" style="width:80%; height:auto;"></div>
         </div>
      </div>
   </div>
</section>-->

<!-- <div class="slider-container-fluid">
        <button class="nav-button left-button">‹</button>
        <div class="slider">
            <div class="slide-track1">
                <div class="slide">
                    <img src="assets/img/1X/Asset 1-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 2-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 3-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 4-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 5-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 6-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 7-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 8-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 9-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 10-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 11-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 12-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 13-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 14-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 15-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 16-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 17-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 18-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 19-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 20-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 21-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 22-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 23-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 24-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 25-100.jpg" height="auto" width="95%" alt="">
                </div>
            </div>
            <div class="slide-track2">
                <div class="slide">
                    <img src="assets/img/1X/Asset 26-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 28-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 29-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 30-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 31-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 32-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 33-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 34-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 35-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 36-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 37-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 38-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 39-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 40-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 41-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 42-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 43-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 44-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 45-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 46-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 47-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 48-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 49-100.jpg" height="auto" width="95%" alt="">
                </div>
                <div class="slide">
                    <img src="assets/img/1X/Asset 50-100.jpg" height="auto" width="95%" alt="">
                </div>
            </div>
        </div>
        <button class="nav-button right-button">›</button>
    </div> -->

   <!-- <div class="row">
      <div class="clientsLogo" style="padding: 0px 40px;">
         <img src="assets/img/NewLogo/Asset157-100.jpg" style="width:14%;">
         <img src="assets/img/NewLogo/Asset156-100.jpg" style="width:14%;">
         <img src="assets/img/NewLogo/Asset158-100.jpg" style="width:14%;">
         <img src="assets/img/NewLogo/Asset159-100.jpg" style="width:14%;">
         <img src="assets/img/NewLogo/Asset160-100.jpg" style="width:14%;">
         <img src="assets/img/NewLogo/Asset161-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset163-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset162-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset164-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset165-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset166-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset167-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset168-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset169-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset170-100.jpg" style="width:14%; margin-top:2%">
         <img src="assets/img/NewLogo/Asset171-100.jpg" style="width:14%; margin-top:2% ; ">
         <img src="assets/img/NewLogo/Asset172-100.jpg" style="width:14%; margin-top:2%;;">
         <img src="assets/img/NewLogo/Asset173-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset174-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset175-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset176-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset177-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset178-100.jpg" style="width:14%; margin-top:2%;" >
         <img src="assets/img/NewLogo/Asset179-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset180-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset181-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset182-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset184-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset185-100.jpg" style="width:14%; margin-top:2%; ">;
         <img src="assets/img/NewLogo/Asset186-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset190-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset191-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset192-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset193-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset194-100.jpg" style="width:13%; margin-top:2%;" >
         <img src="assets/img/NewLogo/Asset195-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset196-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset197-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset198-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset199-100.jpg" style="width:14%; margin-top:2%;">
          <img src="assets/img/New Logo/Asset 200-100" style="width:19%;"> 
         <img src="assets/img/NewLogo/Asset 201-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset 202-100.jpg" style="width:14%; margin-top:2%; ">
         <img src="assets/img/NewLogo/Asset 203-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset 204-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset 205-100.jpg" style="width:14%; margin-top:2%;" >
         <img src="assets/img/NewLogo/Asset 206-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset 207-100.jpg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset 208-100.svg" style="width:14%; margin-top:2%;">
         <img src="assets/img/NewLogo/Asset 209-100.jpg" style="width:14%; margin-top:2%;" >
        
      </div>
   </div> -->


      
 <div class="marquee-wrapper">
            <div class="slider-track" id="sliderTrack">
                <!-- Images will be dynamically inserted here -->
            </div>
        </div>
 

  <script>
        // Sample images with captions (replace with your own images)
         const imagesData = [
  { src: "assets/img/NewLogo/Asset157-100.jpg" },
  { src: "assets/img/NewLogo/Asset156-100.jpg" },
  { src: "assets/img/NewLogo/Asset158-100.jpg" },
  { src: "assets/img/NewLogo/Asset159-100.jpg" },
  { src: "assets/img/NewLogo/Asset160-100.jpg" },
  { src: "assets/img/NewLogo/Asset161-100.jpg" },
  { src: "assets/img/NewLogo/Asset163-100.jpg" },
  { src: "assets/img/NewLogo/Asset162-100.jpg" },
  { src: "assets/img/NewLogo/Asset164-100.jpg" },
  { src: "assets/img/NewLogo/Asset165-100.jpg" },
  { src: "assets/img/NewLogo/Asset166-100.jpg" },
  { src: "assets/img/NewLogo/Asset167-100.jpg" },
  { src: "assets/img/NewLogo/Asset168-100.jpg" },
  { src: "assets/img/NewLogo/Asset169-100.jpg" },
  { src: "assets/img/NewLogo/Asset170-100.jpg" },
  { src: "assets/img/NewLogo/Asset171-100.jpg" },
  { src: "assets/img/NewLogo/Asset172-100.jpg" },
  { src: "assets/img/NewLogo/Asset173-100.jpg" },
  { src: "assets/img/NewLogo/Asset174-100.jpg" },
  { src: "assets/img/NewLogo/Asset175-100.jpg" },
  { src: "assets/img/NewLogo/Asset176-100.jpg" },
  { src: "assets/img/NewLogo/Asset177-100.jpg" },
  { src: "assets/img/NewLogo/Asset178-100.jpg" },
  { src: "assets/img/NewLogo/Asset179-100.jpg" },
  { src: "assets/img/NewLogo/Asset180-100.jpg" },
  { src: "assets/img/NewLogo/Asset181-100.jpg" },
  { src: "assets/img/NewLogo/Asset182-100.jpg" },
  { src: "assets/img/NewLogo/Asset184-100.jpg" },
  { src: "assets/img/NewLogo/Asset185-100.jpg" },
  { src: "assets/img/NewLogo/Asset186-100.jpg" },
  { src: "assets/img/NewLogo/Asset190-100.jpg" },
  { src: "assets/img/NewLogo/Asset191-100.jpg" },
  { src: "assets/img/NewLogo/Asset192-100.jpg" },
  { src: "assets/img/NewLogo/Asset193-100.jpg" },
  { src: "assets/img/NewLogo/Asset194-100.jpg" },
  { src: "assets/img/NewLogo/Asset195-100.jpg" },
  { src: "assets/img/NewLogo/Asset196-100.jpg" },
  { src: "assets/img/NewLogo/Asset197-100.jpg" },
  { src: "assets/img/NewLogo/Asset198-100.jpg" },
  { src: "assets/img/NewLogo/Asset199-100.jpg" },
  { src: "assets/img/NewLogo/Asset201-100.jpg" },
  { src: "assets/img/NewLogo/Asset202-100.jpg" },
  { src: "assets/img/NewLogo/Asset203-100.jpg" },
  { src: "assets/img/NewLogo/Asset204-100.jpg" },
  { src: "assets/img/NewLogo/Asset205-100.jpg" },
  { src: "assets/img/NewLogo/Asset206-100.jpg" },
  { src: "assets/img/NewLogo/Asset 207-100.jpg" },
  { src: "assets/img/NewLogo/Asset 208-100.svg" },
  { src: "assets/img/NewLogo/Asset 209-100.jpg" }
];

        // Duplicate images for seamless infinite scroll
        let allItems = [...imagesData, ...imagesData];

        const sliderTrack = document.getElementById("sliderTrack");
        let currentAnimationTime = 55; // seconds
        let isPlaying = true;
        let animationElement = null;

        // Function to create slide HTML
         function createSlide(item, index) {
    return `<div class="slide-item"><img src="${item.src}" alt="Logo" loading="lazy"></div>`;
  }

        // Render all slides
        function renderSlides() {
            sliderTrack.innerHTML = "";
            allItems.forEach((item, idx) => {
                sliderTrack.innerHTML += createSlide(item, idx);
            });
        }

        // Apply animation speed
        function applyAnimationSpeed(speedInSeconds) {
            // Remove existing animation
            sliderTrack.style.animation = "none";
            // Force reflow
            sliderTrack.offsetHeight;
            // Apply new animation
            sliderTrack.style.animation = `scrollRightToLeft ${speedInSeconds}s linear infinite`;
            if (!isPlaying) {
                sliderTrack.style.animationPlayState = "paused";
            }
        }

        

        
        // Initialize
        renderSlides();
        applyAnimationSpeed(currentAnimationTime);

        // Optional: Smooth initial load
        window.addEventListener("load", () => {
            // Ensure images are loaded
            console.log("Slider ready - images moving right to left!");
        });

        // Double images count for smoother infinite scroll if needed
        // Already done with allItems = [...imagesData, ...imagesData]
        // For extra smoothness on small screen widths, add more duplicates
        if (window.innerWidth < 768) {
            allItems = [...imagesData, ...imagesData, ...imagesData];
            renderSlides();
            applyAnimationSpeed(currentAnimationTime);
        }
    </script>
   
      <!-- INTRO NOTE
   ================================================== -->

<!-- /.intro-note end-->
<section class="home-features topspace30">
   <div class="container-fluid animated fadeInUpNow notransition">
      <div class="small text-center heading">WHAT THEY SAY</div>
      <div class="br-hr type_short">
         <span class="br-hr-h">
         <i class="icon-pencil"></i>
         </span>
      </div>
      <div id="cbp-qtrotator" class="cbp-qtrotator">
         <div class="cbp-qtcontent">
            <img src="assets/img/avatar.png" alt="Saurabh Agarwal">
            <blockquote>
               <p class="bigquote">
                  <i class="icon-quote-left colortext quoteicon"></i>Thanks for the support which you and your team extended to us for the CBT project. Appreciate the efforts which your team had put in to help us achieve the delivery milestones.
                  <br/>Overall it was a good collaboration between us and I hope we work again in the future. My best wishes to Dynamic Pixel and everyone in the team.
               </p>
               <footer>Saurabh Agarwal <a href="https://www.linkedin.com/in/saurabhagarwalinfosec/" target="_blank" style="color: #1177d1">(Founder & Managing Director - Skillcube)</a></footer>
            </blockquote>
         </div>
         <div class="cbp-qtcontent">
            <img src="assets/img/craig-hansen.jpg" alt="Craig Hansen">
            <blockquote>
               <p class="bigquote">
                  <i class="icon-quote-left colortext quoteicon"></i>Dynamic Pixel has contributed to 3Di and its growth by creating training videos based on our innovative curriculum. We found the response time and communication to be excellent. The team was talented and quickly adapted to the ever changing demands of our software.
               </p>
               <footer>Craig Hansen / Academic Director <a href="https://www.linkedin.com/in/craighansennz/" target="_blank" style="color: #1177d1">3Di International</a></footer>
            </blockquote>
         </div>
         <div class="cbp-qtcontent">
            <img src="assets/img/avatar.png" alt="">  
            <blockquote>
               <p class="bigquote">
                  <i class="icon-quote-left colortext quoteicon"></i> It was a pleasant experience working with the talented and hardworking team of Dynamic Pixel, the animation film rendered by Dynamic turned out to be much better than expected, the creatives, the voice over, the scripting, everything was top notch.
               </p>
               <footer>Chinmoy Vajpeyee / Assistant Vice President  <a href="http://adarshcredit.in/" target="_blank" style="color: #1177d1">Adarsh Credit</a></footer>
            </blockquote>
         </div>
         <div class="cbp-qtcontent">
            <img src="assets/img/avatar.png" alt="Client's Voice">
            <blockquote>
               <p class="bigquote">
                  <i class="icon-quote-left colortext quoteicon"></i> Team with talented people. ... I have awarded them multiple projects and they have executed them very professionally.
               </p>
               <footer>E-Learnig Manager  <a href="https://www.linkedin.com/in/asif-ali-khan-44753a15/" target="_blank" style="color: #1177d1">Asif Ali Khan</a></footer>
            </blockquote>
         </div>
      </div>
      <br/>
   </div>
</section>
<!-- Latest Blogs Start -->
<section class="topspace10 grid-section">
   <!--<div class="container-fluid animated fadeInUpNow notransition">-->
      <div class="small text-center heading">OUR LATEST BLOG</div>
      <div class="br-hr type_short">
         <span class="br-hr-h"><i class="icon-pencil"></i></span>
      </div>
      <!--<div class="row">-->
         <!--<main class="grid">-->
            <?php
            
  /*           $sql="SELECT
        p1.*,
        wm2.meta_value
    FROM 
        wp_posts p1
    LEFT JOIN 
        wp_postmeta wm1
        ON (
            wm1.post_id = p1.id 
            AND wm1.meta_value IS NOT NULL
             AND wm1.meta_key = 'single-post-thumbnail'           
        )
    LEFT JOIN 
        wp_postmeta wm2
        ON (
            wm1.meta_value = wm2.post_id
            AND wm2.meta_key = '_wp_attached_file'
            AND wm2.meta_value IS NOT NULL  
        )
    WHERE
        p1.post_status='publish' 
        AND p1.post_type='post'
    ORDER BY 
        p1.post_date DESC LIMIT 3";*/
        
        $sql = 'SELECT p1.*, wm2.meta_value FROM wp_posts p1 LEFT JOIN
wp_postmeta wm1 ON (
wm1.post_id = p1.id
AND wm1.meta_value IS NOT NULL
AND wm1.meta_key = "_thumbnail_id"
)
LEFT JOIN wp_postmeta wm2 ON (wm1.meta_value = wm2.post_id AND wm2.meta_key = "_wp_attached_file"
AND wm2.meta_value IS NOT NULL) WHERE p1.post_status="publish" AND p1.post_type="post"
ORDER BY p1.post_date DESC LIMIT 4';
        
               //$sql="SELECT * FROM wp_posts WHERE post_status='publish' ORDER BY id DESC LIMIT 3";
               $result = $conn->query($sql);
               
               if ($result->num_rows > 0){
               while ($row = $result->fetch_assoc()){ 
                 
               ?>
    <article class="blog-card">
    <a href="/blog/<?php echo $row['post_name']; ?>/" >
      <div class="blog-card__image">
       <?php
$img = $row['meta_value'];
$base_path = "/blog/wp-content/uploads/";

// Get directory and base name
$dir = dirname($img);
$original = basename($img);
$name = pathinfo($original, PATHINFO_FILENAME);
$ext  = pathinfo($original, PATHINFO_EXTENSION);

// Scan directory for all similar files
$folder = $_SERVER['DOCUMENT_ROOT'] . "/blog/wp-content/uploads/" . $dir;
$files = scandir($folder);

$thumbs = [];

foreach ($files as $file) {
    // Match files starting with the same base name
    if (strpos($file, $name) !== false && $file !== $original) {
        $thumbs[] = $file;
    }
}

// Sort smallest to largest
usort($thumbs, function ($a, $b) {
    return filesize($a) - filesize($b);
});

// Final image URL
if (!empty($thumbs)) {
    $thumb_url = $base_path . $dir . "/" . $thumbs[0];  // smallest thumbnail
} else {
    $thumb_url = $base_path . $img; // fallback original
}
?>
<img loading="lazy" decoding="async" src="<?=$thumb_url?>" alt="<?=$row['post_title']?>">
      </div>
      <div class="blog-card__title">
        <p><?php echo substr($row['post_title'],0, 100); ?></p>
      </div>

      <div class="blog-card__details">
          
        <span class="blog-card__details--time"><i class="fa fa-clock-o"></i> <?php echo date('D, d M Y H:i:s', strtotime($row['post_date'])); ?></span>
       <!-- <span class="blog-card__details--like"><i class="fa fa-heart"></i> 15 </span>
        <span class="blog-card__details--view"><i class="fa fa-eye"></i> 1259 </span> -->       
      </div>
      </a>
    </article>
            <!--<article>
               <img src="<?="https://www.dynamicpixel.co.in/blog/wp-content/uploads/".$row['meta_value']; ?>" alt="<?php echo substr($row['post_title'],0, 40); ?>" style="max-height:250px;width:100%">
               <div class="text">
                  <h3><?php echo substr($row['post_title'],0, 40); ?></h3>
                  <p><?php echo substr(strip_tags($row['post_content']), 0, 220); ?></p>
                  <a href="<?php $base_url; ?>blog/<?php echo $row['post_name']; ?>" target="_blank" class="btn btn-primary btn-block">Read More</a>
               </div>
            </article>-->
            <!-- <div class="col-md-4">
               <div class="info-box shadow-large bottom0">
                  <div class="info-box-inner">
                     <div class="info-content text-center">
                        <h4><?php echo substr($row['post_title'],0, 40); ?></h4>
                        <p><?php echo substr(strip_tags($row['post_content']), 0, 250); ?></p>
                     </div>
                     <a style="float:right" class="btn btn-default btn-small" href="<?php $base_url; ?>blog/<?php echo $row['post_name']; ?>"  target="_blank"><i class="icon-link"></i> Read More</a>
                     <div class="clearfix">
                     </div>
                  </div>
               </div>
               </div>-->
            <?php } } ?>
        <!-- </main>-->
     <!-- </div>-->
   <!--</div>-->
</section>

<!-- Latest Blogs Start -->

<!-- <section class="topspace10 grid-section">
          <article class="blog-card">
    <a href="https://dynamicpixel.co.in/blog/instructional-design-accountability-k12-education/">
      <div class="blog-card__image">
       <img loading="lazy" decoding="async" src="https://dynamicpixel.co.in/blog/wp-content/uploads/2026/04/WhatsApp-Image-2026-04-15-at-10.25.11-1024x683.jpeg" alt="When Evaluation Becomes The Objective: Instructional Design And Accountability In K-12 Education">

      </div>
      <div class="blog-card__title">
        <p>When Evaluation Becomes The Objective: Instructional Design And Accountability In K-12 Education</p>
      </div>

      <div class="blog-card__details">
          
        <span class="blog-card__details--time"><i class="fa fa-clock-o"></i> Tue, 14 Apr 2026 11:10:57</span>
        <span class="blog-card__details--like"><i class="fa fa-heart"></i> 15 </span>
        <span class="blog-card__details--view"><i class="fa fa-eye"></i> 1259 </span>       
      </div>
      </a>
    </article>

    <article class="blog-card">
    <a href="https://dynamicpixel.co.in/blog/lms-reduce-compliance-risk-guide/">
      <div class="blog-card__image">
       <img loading="lazy" decoding="async" src="https://dynamicpixel.co.in/blog/wp-content/uploads/2026/04/WhatsApp-Image-2026-04-14-at-16.56.25-1024x576.jpeg" alt="Can an LMS Reduce Compliance Risk? Complete Guide to Proactive Risk Management">

      </div>
      <div class="blog-card__title">
        <p>Can an LMS Reduce Compliance Risk? Complete Guide to Proactive Risk Management</p>
      </div>

      <div class="blog-card__details">
          
        <span class="blog-card__details--time"><i class="fa fa-clock-o"></i> Tue, 14 Apr 2026 11:06:25</span>
       <span class="blog-card__details--like"><i class="fa fa-heart"></i> 15 </span>
        <span class="blog-card__details--view"><i class="fa fa-eye"></i> 1259 </span>     
      </div>
      </a>
    </article>

     <article class="blog-card">
    <a href="https://dynamicpixel.co.in/blog/corporate-learning-2026-trends-strategies/">
      <div class="blog-card__image">
       <img loading="lazy" decoding="async" src="https://dynamicpixel.co.in/blog/wp-content/uploads/2026/04/Untitled-design-52-150x150.png" alt="Corporate Learning in 2026: How Flexible, Tailored L&amp;D Drives Impact">

      </div>
      <div class="blog-card__title">
        <p>Corporate Learning in 2026: How Flexible, Tailored L&amp;D Drives Impact</p>
      </div>

      <div class="blog-card__details">
          
        <span class="blog-card__details--time"><i class="fa fa-clock-o"></i> Tue, 14 Apr 2026 10:53:15</span>
      <span class="blog-card__details--like"><i class="fa fa-heart"></i> 15 </span>
        <span class="blog-card__details--view"><i class="fa fa-eye"></i> 1259 </span>         
      </div>
      </a>
    </article>

    <article class="blog-card">
    <a href="https://dynamicpixel.co.in/blog/top-learning-experience-platforms-corporate-training-india/">
      <div class="blog-card__image">
       <img loading="lazy" decoding="async" src="https://dynamicpixel.co.in/blog/wp-content/uploads/2026/04/Untitled-design-48-150x150.png" alt="Top Learning Experience Platforms for Corporate Training in India (2026 Guide)">

      </div>
      <div class="blog-card__title">
        <p>Top Learning Experience Platforms for Corporate Training in India (2026 Guide)</p>
      </div>

      <div class="blog-card__details">
          
        <span class="blog-card__details--time"><i class="fa fa-clock-o"></i> Tue, 14 Apr 2026 10:13:31</span>
        <span class="blog-card__details--like"><i class="fa fa-heart"></i> 15 </span>
        <span class="blog-card__details--view"><i class="fa fa-eye"></i> 1259 </span>      
      </div>
      </a>
    </article>

</section> -->
<!-- RECENT WORK  -->
<section class="topspace30" style="display:none">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-4 animated fadeInLeftNow notransition">
            <div class="tabs">
               <ul class="nav nav-tabs">
                  <li class="active"><a href="#aboutUs" data-toggle="tab">Overview</a></li>
                  <li><a href="#special" data-toggle="tab">Features</a></li>
                  <li><a href="#dp" data-toggle="tab">About Us</a></li>
               </ul>
               <div class="tab-content">
                  <div class="tab-pane active" id="aboutUs">
                     <p>
                        <img src="assets/img/logo1.png" class="round-image" style="width:80px;height:80px;" alt="Dynamic Pixel Logo"> Dynamic Pixel Multimedia Solutions provides end-to-end &nbsp; e-Learning courses and services.<br><br> We specialize in the innovative use of technology. Our main focus is on developing cost-effective and high-quality custom learning courses.<br><a href="about.php">Read more</a>
                     </p>
                  </div>
                  <div class="tab-pane" id="special">
                     <!--                            <ul class="checklist unstyled">
                        <li>Nesciunt tofu stumptown aliqua</li>
                        <li>Retro synth master</li>
                        <li>Mustache cliche tempor</li>
                        <li>Williamsburg carles vegan</li>
                        <li>Reprehenderit butcher retro</li>
                        <li>Butcher retro keffiyeh</li>
                        </ul>  
                        -->                       
                     <!-- Begin Toggle -->
                     <dl class="faqs" style="border:0px;padding:0;">
                        <dt>Comprehensive courses and Deliberate Assessments.</dt>
                        <dd>Dynamic Pixel Multimedia Solutions provides end-to-end e-Learning solutions. Our e-learning company provides courses which comprise quality content, interactive simulations, graphics and quizzes which make our courses interesting and effective. Our interactive e-Learning courses allow you to participate in the courses anytime, anywhere.</dd>
                        <dt>E-Learning Solutions</dt>
                        <dd>Our e-learning development is highly customized, interactive and simple to use. Our experts create e-Learning courses tailored as per the needs of the client. We create content making use of suitable e-learning technology. With the attitude of an explorer, Dynamic Pixel Multimedia Solutions successfully achieved expertise in almost all the domains of e-learning including K-12 project, E-books, 2D animation, 3D animation, corporate training projects, localization projects, info-graphics, custom learning, game based learning, rapid authoring, mobile learning, ILT (Instructor Led Training), tutorials, etc</dd>
                        <dt>Multi-field solutions. You name it, We do it!</dt>
                        <dd>Our e-Learning courses are custom made by our experts. With the attitude of an explorer, Dynamic Pixel Multimedia Solutions successfully achieved expertise in almost all the domains of e-Learning including k-12 project, e-books, 2D animation, 3D animation, corporate training projects, localization projects, info-graphics, custom learning, game based learning, rapid authoring, mobile learning, ILT (Instructor Led Training), tutorials etc. Corporate training, gaming, interactive modules, 2D-3D animation, etc. In short, you name it, we do it!</dd>
                        <dt>High Quality, Cost-effective and On-time solutions.</dt>
                        <dd>Our high-quality and on-time delivery of solutions attracts clients and makes them stay in business with us till-date, not to mention, our cost-effectiveness. We are known to convert the problems that you put before us into meaningful, innovative and cost-efficient solutions, which are tailored to your requirements.</dd>
                        <dt>Research and Development.</dt>
                        <dd>The Research and Development team of our e-learning development company works rigorously with all the innovations and updates in the Technology and IT Field, which help us keep up-to-date to the change in the requirements of the Client’s and in turn, their confidence in us. We work with Subject Matter Experts (SMEs) to create tailored professional quality training programs. We are involved in content development, course/media development and implementation.</dd>
                     </dl>
                     <!-- End Toggle -->
                  </div>
                  <div class="tab-pane" id="dp">
                     <p>
                        Founded in November 2010, <strong>Dynamic Pixel Multimedia Solutions</strong> have become one of the growing organisations to offer e-learning technology solutions to clients in varied sectors. Initially, we used to take up K-12 educational content development projects for instuitions and schools. Soon we expanded our expertise to producing standard mobile apps, animation videos, and courses that are effective for corporate training purposes.
                        <span id="dots">...</span>
                     </p>
                     <span id="more">
                        <p>
                           We specialise in creating customised animations, eLearning development services, and mobile applications for our clients. Technology is our forte, and we do everything possible in our power to make sure that our clients have the best experience working with them. With years of hard work and dedication, Dynamic Pixel has been able to create an impact in the Indian as well as international markets.
                        </p>
                        <p>
                           If you are looking for a complete learning technology solution in a single roof, you will find it nowhere better than <strong>Dynamic Pixel Multimedia Solutions</strong>.
                        </p>
                        <p>
                           We are all about creating engaging, creative, and colourful content for our clients. If that what you are looking for in e learning companies, Dynamic Pixel is going to give it to you.
                           Our team of professionals is highly qualified, talented, flexible, and collaborative. In order to provide the best output, we will do thorough research on the subject, organisation goals, and budget to ensure that our process meets all the deadlines while maintaining standard quality in the products.
                        </p>
                        <p>
                           We, at Dynamic Pixel, understand that the market is exceptionally dynamic. We keep that in mind while designing our eLearning solutions to give room for updates whenever necessary.We provide everything that technology entails. Some of the solutions that we offer include –
                        </p>
                        <ul style="text-indent: 32px;">
                           <li>Content Curation</li>
                           <li>E-Learning Courses</li>
                           <li>Instructor-Led-Training Content</li>
                           <li>Animations</li>
                           <li>K-12 Content</li>
                           <li>Augmented Reality</li>
                           <li>Virtual Reality</li>
                        </ul>
                        <p>Whatever is the need of the hour, our team will be able to provide it to you at an unbelievable market price.</p>
                        <p>If you want to learn more, get in touch with us.</p>
                     </span>
                     <button onclick="readMore()" id="myBtn">Read more</button>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-8 home-features animated fadeInRightNow notransition">
            <div class="row">
               <div class="col-md-4">
                  <h4><i class="icon icon-book"></i>E-Learning Solutions</h4>
                  <ul>
                     <li><a href="/induction-training.php">Induction Training</a></li>
                     <li><a href="/product-explanation.php">Product Explanation</a></li>
                     <li><a href="/applications-softwares.php">Applications/Softwares</a></li>
                     <li><a href="/animation.php">Animated Videos</a></li>
                     <li><a href="gamebased-learning.php">Game Based Learning</a></li>
                     <li><a href="custom-learning.php">Custom Learning Courses</a></li>
                     <li><a href="/tutorials.php">Tutorials</a></li>
                     <li><a href="/softskills.php">Softskills</a></li>
                     <li><a href="/k-12.php">K-12 Content</a></li>
                  </ul>
               </div>
               <div class="col-md-4">
                  <h4><i class="icon icon-bar-chart"></i> LMS</h4>
                  <ul>
                     <li>We customize Moodle (Most widely used LMS) as per your branding</li>
                     <li>We host it on AWS / Google Cloud / on your custom domain.</li>
                     <li>We provide technical support for LMS(Moodle).</li>
                     <li>If you don't want to maintain LMS, then we also publish your courses on our LMS.</li>
                  </ul>
               </div>
               <div class="col-md-4">
                  <h4><i class="icon icon-mobile-phone"></i>Off The Shelf Content</h4>
                  <p>We offer few Off-the-Shelf Soft-skill Courses. You can either use our LMS or We can provide the SCORM packages also as well that you can upload on your existing LMS and use without any user restrictions</p>
                  <p>We also offer ready-made Kindergarten content that runs flawlessly on all major platforms via all storage devices like USB.</p>
                  <!-- <i class="icon-hand-right"></i> <a href="https://docs.google.com/spreadsheets/d/1YyQZOrqSMlWtT-I1bTqpuBgyPhhdy32VOgub-J-UQ6E/edit" target="_blank">K-12 Library</a><br/>
                     &nbsp;&nbsp;<i class="icon-caret-right"></i> Math & Science 560 topics from 1<sup>st</sup> to 12<sup>th</sup> based on CBSE syllabus<br/>
                     &nbsp;&nbsp;<i class="icon-caret-right"></i> More than 3000 2D animated videos in MP4 format<br/>
                     <i class="icon-hand-right"></i> <a href="softskills.php">Softskills Courses</a><br/>
                     &nbsp;&nbsp;<i class="icon-caret-right"></i> <a href="https://s3.ap-south-1.amazonaws.com/dpmsbucket/samples/Softskills/Micro+Learning/list.html" target="_blank">Micro Learning Courses</a> - really short, to the point, engaging and targeting entry-level employees.<br/>
                     &nbsp;&nbsp;<i class="icon-caret-right"></i> w - detailled, explains different models and target senior-level corporates.<br/>
                     -->
               </div>
            </div>
         </div>
      </div>
</section>

    <section class="container-fluid topspace30" style="background:#F8F8F8;padding-top:40px">
        <div class="small text-center heading" style ="line-height: 1.2;" >Frequently Asked Questions</div>
      <div class="br-hr type_short">
         <span class="br-hr-h">
         <i class="icon-pencil"></i>
         </span>
      </div>
        <div class="row">
            <div class="col-md-12 animated anim-slide notransition">
                 <!-- Begin Toggle -->
                   
                      
                      <div class="row bottomspace30">
         <div class="col-md-6 animated fadeInLeftNow notransition">
           <dl class="faqs" style="border:0px;padding:0; text-align: left; margin-right: 29px;">
                        <dt>What is Dynamic Pixel Multimedia Solutions?</dt>
                        <dd>Dynamic Pixel is a learning solutions company that focuses on creating custom e-learning content tailored to specific training and educational needs. The company designs and delivers learning management systems (LMS) that help organizations manage, track, and enhance learning experiences efficiently. In addition, Dynamic Pixel develops engaging animated and AI videos to simplify complex concepts and improve learner engagement. It also provides K-12 educational solutions, supporting schools and institutions with interactive, technology-driven learning tools that enhance digital education and training outcomes.<br/><a href="https://www.dynamicpixel.co.in/" target="_blank">More Details</a> </dd>
                        <dt>Who can benefit from here?</dt>
                        <dd>Educational institutions, corporate training teams, and enterprises can benefit greatly from these solutions as they are designed to support digital learning, employee training, and performance enhancement. The tools help organizations deliver structured learning programs, upskill learners and employees, streamline training processes, and provide ongoing performance support through interactive and technology-driven learning experiences. <br/>
Learning helps in the acquisition of knowledge and development of necessary skills. It also enables us to create and communicate new ideas. <br/>
So, that is why learning is so important. <br/>
Now, in today’s dynamic world where we have almost all the information in electronic form in our hands (through phone), we need to have learning also accessible through electronic means and this is where e-learning comes into play. Hence, e-learning has become very important in today’s era. 
</dd>
                        <dt>Is there a call-to-action?</dt>
                        <dd>Yes— Visitors are encouraged to explore the various offerings, including courses, LMS platforms, and comprehensive learning solutions, to gain a deeper understanding of how each service meets their specific learning or training needs. By browsing these options, they can discover features, benefits, and use cases, and are also invited to get in touch for further information, demonstrations, or customized solutions tailored to their requirements. 
</dd> 
                     <dt>When was Dynamic Pixel founded?</dt>

                     <dd>The company was founded in November 2010, initially focusing on K–12 educational projects to support schools and academic institutions with engaging digital learning content. Over time, as technology and learning needs evolved, the company expanded into custom e-learning solutions, animated content, and training programs. Along with this growth, it also developed customized plugins for its webite using different technologies and advanced features, enabling more flexible, interactive, and scalable learning experiences across platforms. 
</dd>

                      
                      <dt>How can Dynamic Pixel help in E-Learning Content Development?</dt>
                        <dd>Dynamic Pixel Multimedia Solutions offers 360˚ Solutions for comprehensive E-Learning courses and assessments that enable individuals, learning institutions and enterprise organizations to provide effective training. Our e-learning courses possess quality content, interactive simulations, graphics and quizzes, making learning interesting and effective. Our interactive e-Learning content allows users to take courses anytime, anywhere.</dd>
                      
                      <dt>What makes Dynamic Pixel unique?</dt>
                        <dd>At the heart of our organization lies a strong belief in innovation—“If there is any solution possible, we have it. If not, we will discover it.” This mindset drives us to think creatively, explore new possibilities, and develop effective solutions even for complex and unique challenges. Alongside innovation, we place a strong emphasis on delivering high-quality outcomes, ensuring that every solution meets high standards of performance, reliability, and impact.

We also prioritize building strong and lasting client relationships by understanding client needs, maintaining transparency, and offering consistent support throughout the journey. In addition, we are committed to continuous learning and improvement, constantly upgrading our skills, technologies, and knowledge to stay ahead in an ever-evolving digital and learning landscape.<br/></dd>
                     
                      <dt>What is the process of E-Learning Content Development?</dt>
                        <dd>Different organisations can have different content development processes. Dynamic Pixel follows the following:</br>
                    <i class="fas fa-hand-point-right"></i> <span style ="font-weight:900">Step 1:</span> Create Content Outline – Finalise content outline to freeze what needs to be covered in the Course.<br/>
                    <i class="fas fa-hand-point-right"></i> <span style ="font-weight:900">Step 2:</span> Storyboard – Develop a Storyboard that would have a Voice-Over script, On-Screen-Text and Instructions for graphic designers and developers.<br/>
                    <i class="fas fa-hand-point-right"></i> <span style ="font-weight:900">Step 3:</span> Mock-ups – Create and share all the slides in static form with the client. This gives the idea to the client that how the end product/e-learning course would look like.<br/>
                    <i class="fas fa-hand-point-right"></i> <span style ="font-weight:900">Step 4:</span> VO Recording – In parallel with Mock-ups, we get the voice recorded as per the finalised storyboard. <br/>
                    <i class="fas fa-hand-point-right"></i> <span style ="font-weight:900">Step 5:</span> Multimedia Development + Compilation – Now, basis on the final storyboard, recorded voice-over and final mock-ups we develop required videos, infographics, interactive screens, user interface, question slides, etc and compile all the components to make the interactive e-learning course.<br/>
                    <i class="fas fa-hand-point-right"></i> <span style ="font-weight:900">Step 6:</span> Quality Check – Then the last step is Quality Check from all possible aspects including the End User perspective. If there are any issues or bugs, we rectify and finally deliver the e-learning course.<br/>
We follow <span style ="font-weight:900">Agile Approach</span> where we share the components with the clients and get the feedback and approval at multiple stages so that the product that would be developed would be in-sync with client’s expectations. 
               </dd>
                      <dt>What is LMS (Learning Management system)?</dt>
                        <dd>LMS or Learning Management System is an application or software in which all the e-learning content is stored and users can login to access content from there. It also helps in tracking users’ activities and their performance. This is the fundamental definition of LMS, however different LMS(s) could have different add-on features.</dd>
                        
                      <dt>What is the need of LMS?</dt>
                        <dd>LMS is important to track users’ activities, retention towards E-Learning content and also the understanding of the content.</dd>
                     
                      <dt>What is e-learning content development?</dt>
                        <dd>The process of developing relevant course content is known as e-learning content development.  The e-learning content created should fulfil the learning objectives. <br/>
While crafting the relevant course material experts need to ensure that it makes the learning effective and engaging. 
</dd>
                     </dl>
        
         </div>
         <div class="col-md-6 animated fadeInRightNow notransition">
             <dl class="faqs" style="border:0px;padding:0; text-align: left;">
                        <dt>Can anyone apply for jobs at Dynamic Pixel?</dt>
                        <dd>Yes—individuals who are creative, enjoy taking on challenges, and are driven by continuous professional growth are encouraged to apply. Interested candidates can explore current opportunities and submit their applications through the career page form, where they can share their skills, experience, and interests. This allows the team to better understand their potential and assess how they can contribute to a dynamic, innovative, and growth-oriented work environment.
</dd>
                     
                      <dt>How can I apply for a position?</dt>
                        <dd>Interested candidates can fill out the online application form available on the Careers page, and click on the “View Current Vacancies” button, and share their resume on the mentioned Gmail IDs. Once the application is submitted, the company carefully reviews all profiles and will contact candidates whose qualifications and experience match current or upcoming opportunities, ensuring a smooth, fair, and transparent recruitment process.</dd>
                      
                      <dt>What benefits do the partnership bring?</dt>
                        <dd>Collaborations enable access to cutting-edge technologies, reliable cloud infrastructure, advanced tools, and rich content libraries, allowing the company to deliver more powerful and future-ready solutions. By working closely with strategic partners, these collaborations ensure that solutions are robust, scalable, and highly innovative, while also maintaining performance, security, and flexibility to meet diverse client needs. This collaborative approach helps clients benefit from the latest advancements and achieve long-term success in their digital learning initiatives.
</dd>
                      <dt>What products does Dynamic Pixel Multimedia Solutions offer?</dt>
                        <dd>"KnowxBox, KinderSpecial, and HACC Gen are specialized platforms designed to cater to diverse learning and training needs. KnowxBox offers a comprehensive suite of soft skills and professional development courses for learners and organizations. KinderSpecial focuses on educational content and developmental programs specifically designed for children, fostering early learning and cognitive growth. HACC Gen provides tools, modules, and resources for general training, compliance, and knowledge management, supporting efficient learning and skill enhancement across various sectors."<br/> 
 <a href="https://www.dynamicpixel.co.in/products.php" target="_blank">More Details</a><br/>
</dd>
                      <dt>Do you provide onboarding and technical support for these products?</dt>
                        <dd>"We provide comprehensive support for all our products, starting with personalized onboarding assistance to help new users get familiar with the platform and its features. This is followed by structured training sessions designed to ensure effective usage and skill development. Additionally, we offer ongoing technical support to address any questions, troubleshoot issues, and provide timely updates, ensuring a seamless and efficient experience for all users."
</dd>
                      <dt>Who is KnowxBox best suited for?</dt>
                        <dd>"KnowxBox is an ideal solution for corporates, training providers, educational institutions, and organizations of all sizes that aim to centralize and streamline their learning content. It allows companies to manage employee training programs efficiently, enables training providers to deliver structured courses to learners seamlessly, and helps educational institutions organize curricula and track student progress effectively. By consolidating learning materials, assessments, and performance analytics in one platform, KnowxBox ensures consistency, accessibility, and measurable outcomes for all types of learners and organizational goals." <br/><a href="https://www.knowxbox.com/" target="_blank">More Details</a>
</dd>
                     
                      <dt>Can KnowxBox integrate with existing systems?</dt>
                        <dd>"Yes, KnowxBox is designed to seamlessly integrate with existing Learning Management Systems (LMSs), Human Resource (HR) systems, and a wide range of third-party tools. This integration enables organizations to synchronize user data, track learning progress, and manage training workflows without duplicating efforts. By connecting with other platforms, KnowxBox ensures a unified learning ecosystem, enhances operational efficiency, and allows organizations to leverage their existing infrastructure while delivering a consistent and streamlined learning experience to employees and learners." </dd>
                      
                      <dt>What is KinderSpecial?
</dt>
                        <dd>"KinderSpecial is a comprehensive, child-focused digital learning solution specifically designed to support early childhood education. It offers a wide range of interactive and engaging content, including educational games, animations, storytelling modules, and activity-based learning resources that make learning fun and effective for young children. The platform emphasizes cognitive, social, and emotional development, helping children build foundational skills in literacy, numeracy, creativity, and problem-solving. With its intuitive interface and age-appropriate design, KinderSpecial ensures a safe, stimulating, and personalized learning experience that encourages curiosity and lifelong learning from an early age." 
</dd>
                      <dt>What is HACC Gen?</dt>
                        <dd>"HACC Gen, which stands for Human-Ai Collaborative Content Generator, is an advanced digital platform designed to assist organizations, educators, and content creators in producing high-quality learning and knowledge resources efficiently. It leverages the combined strengths of human expertise and artificial intelligence to generate interactive content, training modules, assessments, and other educational materials. Users can guide the AI to align content with specific learning objectives, curricula, or organizational standards, while retaining the ability to review, edit, and enhance the output. HACC Gen streamlines content creation, reduces development time, and ensures that learning materials are accurate, engaging, and tailored to the needs of diverse audiences."<br/><a href="https://www.dynamicpixel.co.in/haccgen.php" target="_blank">More Details</a> 
</dd>

<dt>How does HACC Gen support compliance and assessments?</dt>
<dd>"HACC Gen supports compliance and assessments by enabling organizations to create, manage, and deliver training content that aligns with regulatory standards, industry guidelines, and internal policies. The platform allows instructional designers and compliance teams to develop training modules, interactive courses, and assessment materials that ensure learners understand and adhere to required procedures. HACC Gen can automatically generate quizzes, tests, and evaluation tools based on the content, allowing organizations to assess knowledge retention, identify learning gaps, and certify completion. Additionally, it maintains detailed tracking and reporting of learner progress, completion status, and assessment results, which is critical for audits, regulatory compliance, and continuous improvement of training programs. By integrating AI-driven content generation with human oversight, HACC Gen ensures that compliance materials are accurate, up-to-date, and tailored to the specific requirements of the organization or industry."<br/><a href="https://www.dynamicpixel.co.in/haccgen.php" target="_blank">More Details</a></dd>
                     </dl>
         </div>
      </div>
      
                     
                 
                     <!-- End Toggle -->
             
              </div>
</section>
<!-- ================================================== -->
<!-- /.recent-projects-home end-->
<!-- BEGIN CALL TO ACTION PANEL
   ================================================== -->
<!-- /. end call to action-->
</div>
<!-- /.wrapsemibox end-->
<!-- BEGIN FOOTER
   ================================================== -->
<?php include("includes/footer.php"); ?>
<!-- /footer section end-->
 <script>
document.addEventListener("DOMContentLoaded", function () {
    const iframe = document.querySelector(".iframe_banner");

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {

                iframe.src = iframe.dataset.src;

                // fade-in
                iframe.onload = () => iframe.style.opacity = 1;

                observer.disconnect();
            }
        });
    }, { threshold: 0.25 });

    observer.observe(iframe);
});
</script>

<script type="application/ld+json">{
   "@context" : "http://schema.org",
   "@type" : "LocalBusiness",
   "name" : " Dynamic Pixel",
   "image" : " https://www.dynamicpixel.co.in/img/logo.png ",
   "telephone" : " 𝟎𝟏𝟐𝟎-𝟒𝟏𝟏𝟗𝟏𝟏𝟗 ",
   "email" : " 𝐢𝐧𝐟𝐨@𝐝𝐲𝐧𝐚𝐦𝐢𝐜𝐩𝐢𝐱𝐞𝐥.𝐜𝐨.𝐢𝐧 ",
   "address" : { 
   "@type" : "PostalAddress", 
   "streetAddress" : " 𝐒𝐞𝐜𝐨𝐧𝐝 𝐅𝐥𝐨𝐨𝐫, 𝐒𝐮𝐧𝐫𝐢𝐬𝐞 𝐌𝐚𝐥𝐥, 𝐒𝐞𝐜-𝟏𝟏, ", 
   "addressLocality" : " 𝐕𝐚𝐬𝐮𝐧𝐝𝐡𝐚𝐫𝐚", 
   "addressRegion" : " 𝐆𝐡𝐚𝐳𝐢𝐚𝐛𝐚𝐝, 𝐔𝐭𝐭𝐚𝐫 𝐏𝐫𝐚𝐝𝐞𝐬𝐡 ", 
   "addressCountry" : " 𝐈𝐧𝐝𝐢𝐚 ", 
   "postalCode" : " 𝟐𝟎𝟏𝟎𝟏𝟐 " 
   }, 
   "url" : " https://www.dynamicpixel.co.in ", 
   "aggregateRating" : { 
   "@type" : "AggregateRating", 
   "ratingValue" : "4.9", 
   "bestRating" : "5", 
   "ratingCount" : "2090" 
   }, 
   "priceRange" : " ☎ 𝟎𝟏𝟐𝟎-𝟒𝟏𝟏𝟗𝟏𝟏𝟗 | ☒ 𝐢𝐧𝐟𝐨@𝐝𝐲𝐧𝐚𝐦𝐢𝐜𝐩𝐢𝐱𝐞𝐥.𝐜𝐨.𝐢𝐧" 
   }
</script>

<script>
  const slides = document.querySelectorAll('.carousel-slide');
  const dots = document.querySelectorAll('.carousel-dots .dot');
  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active');
      dots[i].classList.remove('active');
    });
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    currentSlide = index;
  }

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      showSlide(i);
    });
  });

  setInterval(() => {
       let next = (currentSlide + 1) % slides.length;
   showSlide(next);
   }, 5000);  

  // Show first slide initially
  showSlide(0);
</script>



<script>
   const slider = document.querySelector('.slider');
   const slides = document.querySelectorAll('.slide');
   let currentIndex = 0; // Current slide index

   function slideNext() {
      currentIndex++;
      if (currentIndex >= slides.length) {
         currentIndex = 0;
      }
      updateSlider();
   }

   function slidePrev() {
      currentIndex--;
      if (currentIndex < 0) {
         currentIndex = slides.length - 1;
      }
      updateSlider();
   }

   function updateSlider() {
      const slideWidth = slides[0].offsetWidth;
      slider.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
   }

// Example event listeners (you can customize these)
document.querySelector('.next-btn').addEventListener('click', slideNext);
document.querySelector('.prev-btn').addEventListener('click', slidePrev);

   /* ---------------------------------------------------------------------- */
   /*   Carousel
    /* ---------------------------------------------------------------------- */
   $(window).load(function(){
       $('#carousel-projects').carouFredSel({
           responsive: true,
           items       : {
               width       : 200,
               height      : 250,
               visible     : {
                   min         : 1,
                   max         : 4
               }
           },
           width: '200px',
           height: '250px',
           auto: true,
           circular : true,
           infinite : false,
           prev : {
               button       : "#car_prev",
               key          : "left"
           },
           next : {
               button       : "#car_next",
               key          : "right"
           },
           swipe: {
               onMouse: true,
               onTouch: true
           },
           scroll: {
               easing: "",
               duration: 1200
           }
       });
   });
</script>
<script>
   //CALL TESTIMONIAL ROTATOR
   $( function() {
       /*
        - how to call the plugin:
        $( selector ).cbpQTRotator( [options] );
        - options:
        {
        // default transition speed (ms)
        speed : 700,
        // default transition easing
        easing : 'ease',
        // rotator interval (ms)
        interval : 8000
        }
        - destroy:
        $( selector ).cbpQTRotator( 'destroy' );
        */
       $( '#cbp-qtrotator' ).cbpQTRotator();
   } );
</script>
<script>
   //CALL PRETTY PHOTO
   $(document).ready(function(){
       $("a[data-gal^='prettyPhoto']").prettyPhoto({social_tools:'', animation_speed: 'normal' , theme: 'dark_rounded'});
   });
</script>
<script>
   //MASONRY
   $(document).ready(function(){
       var $container = $('#content');
       $container.imagesLoaded( function(){
           $container.isotope({
               filter: '*',
               animationOptions: {
                   duration: 750,
                   easing: 'linear',
                   queue: false
               }
           });
       });
       $('#filter a').click(function (event) {
           $('a.selected').removeClass('selected');
           var $this = $(this);
           $this.addClass('selected');
           var selector = $this.attr('data-filter');
           $container.isotope({
               filter: selector
           });
           return false;
       });
   });
</script>
<script>
   //ROLL ON HOVER
   $(function() {
       $(".roll").css("opacity","0");
       $(".roll").hover(function () {
               $(this).stop().animate({
                   opacity: .8
               }, "slow");
           },
           function () {
               $(this).stop().animate({
                   opacity: 0
               }, "slow");
           });
   });
</script>
<script>
   /* ---------------------------------------------------------------------- */
   /*   Accordion 1
    /* ---------------------------------------------------------------------- */
   /*!
    */
   $(document).ready(function()
   {
       //Add Inactive Class To All Accordion Headers
       $('.accordion-header').toggleClass('inactive-header');
       //Set The Accordion Content Width
       var contentwidth = $('.accordion-header').width();
       $('.accordion-content').css({'width' : contentwidth });
       //Open The First Accordion Section When Page Loads
       //$('.accordion-header').first().toggleClass('active-header').toggleClass('inactive-header');
      // $('.accordion-content').first().slideDown().toggleClass('open-content');
       // The Accordion Effect
       $('.accordion-header').click(function () {
           if($(this).is('.inactive-header')) {
               $('.active-header').toggleClass('active-header').toggleClass('inactive-header').next().slideToggle().toggleClass('open-content');
               $(this).toggleClass('active-header').toggleClass('inactive-header');
               $(this).next().slideToggle().toggleClass('open-content');
           }
           else {
               $(this).toggleClass('active-header').toggleClass('inactive-header');
               $(this).next().slideToggle().toggleClass('open-content');
           }
       });
       return false;
   });
   /* ---------------------------------------------------------------------- */
   /*   Accordion 2
    /* ---------------------------------------------------------------------- */
   /*   Toggles
    /* ---------------------------------------------------------------------- */
   $(document).ready(function () {
       $('.faqs dd').hide(); // Hide all DDs inside .faqs
       $('.faqs dt').hover(function(){$(this).addClass('hover')},function(){$(this).removeClass('hover')}).click(function(){ // Add class "hover" on dt when hover
           $(this).next().slideToggle('normal'); // Toggle dd when the respective dt is clicked
       });
   });
   
</script>
<?php 
   if(isset($_SESSION['sessionuser'])){
   
      $now = time(); 
           if ($now > $_SESSION['expire']) {
               session_destroy();
           }
   
   if($_SESSION['sessionuser'] =='dpAdmin'){
   echo '<script>document.getElementById("manageuser").style.display = "block"; </script>';
   }
   }
    
   ?>
<script type="text/javascript">
   $( document ).ready(function() {      
       var isMobile = window.matchMedia("only screen and (max-width: 760px)");
   
       if (isMobile.matches) {
           //Conditional script here
           document.getElementById("myVideo").controls = true;
       }
    });
   
   function readMore() {
     var dots = document.getElementById("dots");
     var moreText = document.getElementById("more");
     var btnText = document.getElementById("myBtn");
   
     if (dots.style.display === "none") {
       dots.style.display = "inline";
       btnText.innerHTML = "Read more"; 
       moreText.style.display = "none";
     } else {
       dots.style.display = "none";
       btnText.innerHTML = "Read less"; 
       moreText.style.display = "inline";
     }
   }
</script>
<script language="JavaScript">
   function fullScreen(theURL) {
    var aiccQString=(theURL);
    window.open(aiccQString,'','width=1004, height=540, leftmargin="0", topmargin="0", scrollbar=no, location=no');
    window.opener = window;
   }
          function fullScreen1(theURL) {
    var aiccQString=(theURL);
    window.open(aiccQString,'','width=850, height=580, leftmargin="0", topmargin="0", scrollbar=no, location=no');
    window.opener = window;
   }
          function fullScreen2(theURL) {
    var aiccQString=(theURL);
    window.open(aiccQString,'','width=800, height=641, leftmargin="0", topmargin="0", scrollbar=no, location=no');
    window.opener = window;
   }
          function fullScreen3(theURL) {
    var aiccQString=(theURL);
    window.open(aiccQString,'','width=750, height=540, leftmargin="0", topmargin="0", scrollbar=no, location=no');
    window.opener = window;
   }
   function fullScreen4(theURL) {
    var aiccQString=(theURL);
    window.open(aiccQString,'','width=800, height=540, leftmargin="0", topmargin="0", scrollbar=no, location=no');
    window.opener = window;
   }
   function fullScreen5(theURL) {
    var aiccQString=(theURL);
    window.open(aiccQString,'','width=950, height=620, leftmargin="0", topmargin="0", scrollbar=no, location=no');
    window.opener = window;
   }
   
   
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "How is E-learning different from traditional class-based Learning?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "E-learning is an electronic form of learning that doesn’t require the physical presence of the instructor and learner. It is carried out through electronic devices like laptop, computer, smart-phone or a tablet while sitting at any corner of the world."
    }
  },{
    "@type": "Question",
    "name": "Who will be benefitted the most from the E-learning course?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "E-learning is specifically meant to be beneficial for following types of individuals with the following needs.
* Those who can’t travel and wish to learn at their own pace.
* Those who are environment enthusiast and want to adopt a paperless mode of studying.
* Those who are engaged in the job sector and carrying out their studies simultaneously."
    }
  },{
    "@type": "Question",
    "name": "How K-12 online learning solution is different from classroom based learning?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "In K-12 online learning solution, learning and teaching are possible even when the school
buildings are closed. It takes places over a digital platform that can be accessed via a device
and an internet connection."
    }
  }]
}
</script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/bxslider/4.2.5/jquery.bxslider.js'></script>
<script>
   /**********************/
   /*   Client carousel   */
   /**********************/
   $('.carousel-client').bxSlider({
   auto: true,
      slideWidth: 234,
      minSlides: 2,
      maxSlides: 5,
      controls: false
   });
   
</script>

<!-- /footer section end-->
<script>
    /* ---------------------------------------------------------------------- */
    /*  Accordion
     /* ---------------------------------------------------------------------- */
    var clickElem = $('#accordion div h4');
    clickElem.on('click', function(){
        var $this = $(this),
            parentCheck = $this.parent('div');
        if( !parentCheck.hasClass('active')) {
            var accordItems = $('#accordion div');
            accordItems.removeClass('active');
            parentCheck.addClass('active');
        }
    });
</script>

<script>
        document.addEventListener("DOMContentLoaded", function () {
        const slider = document.querySelector('.slider');
        const leftButton = document.querySelector('.left-button');
        const rightButton = document.querySelector('.right-button');
        const slideWidth = slider.querySelector('.slide').offsetWidth;
        const moveAmount = slideWidth * 2; // Move by two slides
        let currentPosition = 0;

        leftButton.addEventListener('click', () => {
            currentPosition = Math.max(currentPosition - moveAmount, 0);
            slider.scrollTo({ left: currentPosition, behavior: 'smooth' });
            });

        rightButton.addEventListener('click', () => {
            currentPosition = Math.min(currentPosition + moveAmount, slider.scrollWidth - slider.clientWidth);
            slider.scrollTo({ left: currentPosition, behavior: 'smooth' });
            });
        });
    </script>
</body>
</html>