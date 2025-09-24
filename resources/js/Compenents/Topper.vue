<script setup>
import { Link, usePage, Head } from "@inertiajs/vue3";
const page = usePage();
</script>

<template>
  <Head>
    <link rel="shortcut icon" :href="`/logo/${page.props.setting.site_favicon}`" />
  </Head>

  <!-- Large Screen Topbar -->
  <div
    class="container-fluid bg-warning text-white py-2 px-5 d-none d-lg-block animate__animated animate__fadeInDown"
  >
    <div class="row align-items-center">
      <!-- Social Icons -->
      <div class="col-lg-8 d-flex align-items-center gap-2 border-2">
        <a
          :href="page.props.setting.twitter_link || '#'"
          class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float"
        >
          <i class="fab fa-twitter twitter-icon"></i>
        </a>
        <a
          :href="page.props.setting.fb_link || '#'"
          class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float"
        >
          <i class="fab fa-facebook-f facebook-icon"></i>
        </a>
        <a
          :href="page.props.setting.linkedin_link || '#'"
          class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float"
        >
          <i class="fab fa-linkedin-in linkedin-icon"></i>
        </a>
        <a
          :href="page.props.setting.instagram_link || '#'"
          class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float"
        >
          <i class="fab fa-instagram instagram-icon"></i>
        </a>
        <a
          :href="page.props.setting.instagram_link || '#'"
          class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float"
        >
          <i class="fab fa-youtube youtube-icon"></i>
        </a>
        <!-- contact -->
        <div class="d-flex align-items-center ms-auto">
            <a
              :href="page.props.setting.youtube_link || '#'"
              class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float social-btn ms-auto"
            >
              <i class="fas fa-map-marker-alt " style="color: red;"></i>
            </a>
            <span class="mx-1">01915985336</span> <!-- gap adjust -->
            <a
              :href="page.props.setting.youtube_link || '#'"
              class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float social-btn"
            >
              <i class="fas fa-envelope"></i>

            </a>
            <span class="mx-1">fiforeg@gmail.com</span>
            <a
              :href="page.props.setting.youtube_link || '#'"
              class="btn btn-sm btn-outline-light btn-sm-square rounded-circle hover-float social-btn"
            >
              <i class="fas fa-phone"></i>
            </a>
            <span class="mx-1">01915985336</span>
          </div>


      </div>


      <!-- Auth Links -->
      <div class="col-lg-4 text-end">
        <div class="d-inline-flex align-items-center gap-3">
          <Link v-if="!page.props.user.login" href="/register" class="text-dark text-decoration-none hover-underline">
            <small><i class="fa fa-user me-1"></i>Register</small>
          </Link>
          <Link v-if="!page.props.user.login" href="/login" class="text-dark text-decoration-none hover-underline">
            <small><i class="fa fa-sign-in-alt me-1"></i>Login</small>
          </Link>
          <Link v-if="page.props.user.login" href="/logout" class="text-dark text-decoration-none hover-underline">
            <small><i class="fa fa-sign-out-alt me-1"></i>Logout</small>
          </Link>
          <Link
            v-if="page.props.user.login"
            :href="page.props.user.authUser.user_type === 'admin' ? '/admin/dashboard' : '/student/dashboard'"
            class="text-dark text-decoration-none hover-underline"
          >
            <small><i class="fa fa-home me-1"></i>Dashboard</small>
          </Link>
        </div>
      </div>
    </div>
  </div>

  <!-- Small Screen Topbar -->
<div class="container-fluid bg-warning text-white py-2 px-2 d-block d-lg-none animate__animated animate__fadeInDown">
  <div class="d-flex flex-column gap-2">

    <!-- Top Row: Social Icons + User Links -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <!-- Social Icons -->
      <div class="d-flex gap-2 flex-wrap">
        <Link :href="page.props.setting.twitter_link || '#'" class="text-white"><i class="fab fa-twitter"></i></Link>
        <Link :href="page.props.setting.fb_link || '#'" class="text-white"><i class="fab fa-facebook-f"></i></Link>
        <Link :href="page.props.setting.linkedin_link || '#'" class="text-white"><i class="fab fa-linkedin-in"></i></Link>
        <Link :href="page.props.setting.instagram_link || '#'" class="text-white"><i class="fab fa-instagram"></i></Link>
        <Link :href="page.props.setting.youtube_link || '#'" class="text-white"><i class="fab fa-youtube"></i></Link>
      </div>

      <!-- User Links -->
      <div class="d-flex gap-2 flex-wrap">
        <Link v-if="!page.props.user.login" href="/register" class="text-white"><i class="fa fa-user"></i></Link>
        <Link v-if="!page.props.user.login" href="/login" class="text-white"><i class="fa fa-sign-in-alt"></i></Link>
        <Link v-if="page.props.user.login" href="/logout" class="text-white"><i class="fa fa-sign-out-alt"></i></Link>
        <Link v-if="page.props.user.login"
              :href="page.props.user.authUser.user_type === 'admin' ? '/admin/dashboard' : '/student/dashboard'"
              class="text-white">
          <i class="fa fa-home"></i>
        </Link>
      </div>
    </div>

    <!-- Bottom Row: Contact Info -->
    <div class="d-flex flex-column gap-1">
      <div class="d-flex align-items-center gap-2">
        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle social-btn">
          <i class="fas fa-map-marker-alt" style="color: red;"></i>
        </a>
        <span class="small">01915985336</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle social-btn">
          <i class="fas fa-envelope"></i>
        </a>
        <span class="small">fiforeg@gmail.com</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle social-btn">
          <i class="fas fa-phone"></i>
        </a>
        <span class="small">01915985336</span>
      </div>
    </div>

  </div>
</div>


</template>

<style scoped>
.btn-sm-square {
  width: 35px;
  height: 35px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease, background-color 0.3s ease;
}
.hover-float:hover {
  transform: translateY(-3px) scale(1.05);
  background-color: #ffffff22;
}
.hover-underline {
  position: relative;
  transition: color 0.3s ease;
}
.hover-underline::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 0%;
  height: 1px;
  background-color: #fff;
  transition: width 0.3s ease;
}
.hover-underline:hover::after {
  width: 100%;
}

.twitter-icon {
  color: #1DA1F2; /* Twitter এর অরিজিনাল কালার */
}


.facebook-icon {
  color: #1877F2; /* Facebook official color */
}

.linkedin-icon {
  color: #0A66C2; /* LinkedIn official color */
}

.instagram-icon {
  color: #E4405F; /* Instagram official color */
}

.youtube-icon {
  color: #FF0000; /* YouTube official color */
}

.social-btn {
  margin: 0 5px; /* বাম-ডান gap 5px */
}

</style>
