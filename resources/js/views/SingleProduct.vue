<template>
    <!-- <Checkout :message="parentMessage" hidden /> -->
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <img :src="product.image" :alt="product.name" />
                <h3 class="title" v-html="product.name"></h3>
                <p class="text-muted">{{ product.description }}</p>
                <h4>
                    <span class="small-text text-muted float-left"
                        >$ {{ product.price }}</span
                    >
                    <span class="small-text float-right"
                        >Available Quantity: {{ product.units }}</span
                    >
                </h4>
                <br />
                <hr />
                <router-link
                    :to="{
                        name: 'checkout',
                        params: {
                            pid: product.id,
                            ppr: product.price,
                            pn: product.name,
                            pu: product.units,
                        },
                    }"
                    class="col-md-4 btn btn-sm btn-primary float-right"
                    >Buy Now</router-link
                >
            </div>
        </div>
    </div>
</template>

<script>
// import Checkout from "./Checkout.vue";
export default {
    // components: {
    //     Checkout,
    // },
    data() {
        return {
            // m: "Привет из родителя!",
            product: [],
        };
    },
    beforeMount() {
        let url = `/api/products/${this.$route.params.id}`;
        axios.get(url).then((response) => (this.product = response.data));
    },
};
</script>

<style scoped>
.small-text {
    font-size: 18px;
}
.title {
    font-size: 36px;
}
</style>
