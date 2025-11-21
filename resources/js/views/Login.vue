<template>
  <div class="login">
    <h2>Login</h2>

    <form @submit.prevent="login">
      <input v-model="email" placeholder="Email" type="email" /><br><br>
      <input v-model="password" placeholder="Password" type="password" /><br><br>
      <button>Login</button>
    </form>

    <p style="color:red">{{ error }}</p>
  </div>
</template>

<script>
import api from "../axios";
import { useAuthStore } from "../store/auth";

export default {
  data() {
    return {
      email: "",
      password: "",
      error: "",
    };
  },

  methods: {
    async login() {
      try {
        const res = await api.post("/login", {
          email: this.email,
          password: this.password,
        });
        const auth = useAuthStore();
        auth.setToken(res.data.access_token);
        await auth.fetchUser();
        // localStorage.setItem("token", res.data.access_token);
        this.$router.push("/products");
      } catch (e) {
        console.log("LOGIN ERROR:", e.response?.data ?? e);
        this.error = e.response?.data?.message ?? "Something went wrong";
        // this.error = "Invalid credentials";
      }
    },
  },
};
</script>
