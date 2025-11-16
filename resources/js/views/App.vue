<template>
    <div>
        <nav class="navbar navbar-expand-md navbar-light navbar-laravel">
            <div class="container">
                <router-link :to="{ name: 'home' }" class="navbar-brand"
                    >Big Store</router-link
                >
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div
                    class="collapse navbar-collapse"
                    id="navbarSupportedContent"
                >
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto"></ul>
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <router-link
                            :to="{ name: 'login' }"
                            class="nav-link"
                            v-if="!isLoggedIn"
                            >Login</router-link
                        >
                        <router-link
                            :to="{ name: 'register' }"
                            class="nav-link"
                            v-if="!isLoggedIn"
                            >Register</router-link
                        >
                        <span v-if="isLoggedIn">
                            <router-link
                                :to="{ name: 'userboard' }"
                                class="nav-link"
                                v-if="user_type == 0"
                            >
                                Hi, {{ name }}</router-link
                            >

                            <router-link
                                :to="{ name: 'admin' }"
                                class="nav-link"
                                v-if="user_type == 1"
                            >
                                Hi, {{ name }}</router-link
                            >
                        </span>
                        <li class="nav-link" v-if="isLoggedIn" @click="logout">
                            Logout
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <main class="py-4">
            <div
                class="carousel slide"
                id="carouselControls"
                data-bs-ride="carousel"
            >
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img
                            class="d-block w-100"
                            src="https://media.istockphoto.com/id/471670122/photo/photovoltaic-solar-panels.webp?a=1&b=1&s=612x612&w=0&k=20&c=_3QtnEM4yhqm6jsd5DenmTYymBmL0lFSzz8XJF92EQ4="
                            alt=""
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            class="d-block w-100"
                            src="https://media.istockphoto.com/id/1501760233/photo/wanaka-twilight.webp?a=1&b=1&s=612x612&w=0&k=20&c=8bhYzMBxXjuiXxeOiODJvn9YUXY4CgEoXBti9UEH8cQ="
                            alt=""
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            class="d-block w-100"
                            src="https://media.istockphoto.com/id/1319951877/photo/engineer-with-hardhat-on-construction-site-looking-at-blueprint-and-plans.webp?a=1&b=1&s=612x612&w=0&k=20&c=-foNyiUBz-77-N36Ge20gWU1_2GbIu3RSnVenc79Q-Y="
                            alt=""
                        />
                    </div>
                </div>
                <a
                    class="carousel-control-prev"
                    role="button"
                    href="#carouselControls"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon"></span>
                </a>
                <a
                    class="carousel-control-next"
                    role="button"
                    href="#carouselControls"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon"></span>
                </a>
            </div>
            <router-view @loggedIn="change"></router-view>
        </main>
    </div>
</template>
<script>
export default {
    data() {
        return {
            name: null,
            user_type: 0,
            isLoggedIn: localStorage.getItem("bigStore.jwt") != null,
        };
    },
    mounted() {
        this.setDefaults();
    },
    methods: {
        setDefaults() {
            if (this.isLoggedIn) {
                let user = JSON.parse(localStorage.getItem("bigStore.user"));
                this.name = user.name;
                this.user_type = user.is_admin;
            }
        },
        change() {
            this.isLoggedIn = localStorage.getItem("bigStore.jwt") != null;
            this.setDefaults();
        },
        logout() {
            localStorage.removeItem("bigStore.jwt");
            localStorage.removeItem("bigStore.user");
            this.change();
            this.$router.push("/");
        },
    },
};
</script>
<style scoped>
.carousel-item {
    height: 1000px;
}

.carousel-item img {
    height: 1000px;
}
</style>
