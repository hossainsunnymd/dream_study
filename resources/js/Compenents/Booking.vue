<script setup>
import { usePage, Link } from "@inertiajs/vue3";
import BookingForm from "./BookingForm.vue";

const page = usePage();


</script>

<template>
    <!-- Header Start -->
    <div
        class="container-fluid bg-breadcrumb"
        :style="{
            backgroundImage:`url(/logo/${page.props.setting.booking_banner_image})`,
            backgroundSize: 'cover',
            backgroundPosition: 'center',
            backgroundRepeat: 'no-repeat',
            height: '400px',
        }"
    >
        <div class="container text-center py-5" style="max-width: 900px">
            <h3 class="text-white display-3 mb-4">
                {{
                    page.props.university
                        ? page.props.university.name
                        : "Book Your Destination"
                }}
            </h3>
             <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item">
                    <Link href="/" class="text-white-50 text-decoration-none">Home</Link>
                </li>
                <li class="breadcrumb-item">
                    <Link href="/about" class="text-white-50 text-decoration-none">About</Link>
                </li>
                <li class="breadcrumb-item">
                    <Link href="/services" class="text-white-50 text-decoration-none">Services</Link>
                </li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Tour Booking Start -->
    <BookingForm />
    <!-- Tour Booking End -->
</template>

<style scoped></style>
