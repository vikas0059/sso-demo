<template>
  <div>
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <h2>Products</h2>

      <div v-if="user">
        Logged in as: <strong>{{ user.name }}</strong>
        <button @click="logout" style="margin-left: 10px;">Logout</button>
      </div>
    </div>

    <form @submit.prevent="saveProduct">
      <input v-model="name" placeholder="Name" /><br><br>
      <input v-model="price" placeholder="Price" type="number" /><br><br>
      <button>Save</button>
    </form>

    <hr/>

    <table border="1px" cellpadding="20" cellspacing="5">
      <thead>
        <tr>
          <th>Product Name</th>
          <th>Price</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in products" :key="item.id">
          <td>{{ item.name }}</td>
          <td>{{ item.price }}</td>
          <td><button @click="edit(item)" style="margin-right: 5px;">Edit</button>
        <button @click="remove(item.id)">Delete</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import api from "../axios";
import { useAuthStore } from "../store/auth"; 

export default {
  data() {
    return {
      products: [],
      name: "",
      price: "",
      editingId: null,
      // user: null,
    };
  },

  async mounted() {
    const auth = useAuthStore();
    await auth.fetchUser();
    // this.loadUser();
    this.load();
  },

  computed: {
    user() {
      return useAuthStore().user;
    }
  },

  methods: {

    // async loadUser() {
    //   try {
    //     const res = await api.get("/user");
    //     this.user = res.data;

    //   } catch(e) {
    //     console.log("Not logged in!");
    //   }
    // },

    async logout() {
      const auth = useAuthStore();
      auth.logout();
      // localStorage.removeItem('token');
      window.location.href = '/login';
    },

    async load() {
      const res = await api.get("/products");
      this.products = res.data;
    },

    edit(item) {
      this.editingId = item.id;
      this.name = item.name;
      this.price = item.price;
    },

    async saveProduct() {
      if (this.editingId) {
        await api.put(`/products/${this.editingId}`, {
          name: this.name,
          price: this.price,
        });
      } else {
        await api.post("/products", {
          name: this.name,
          price: this.price,
        });
      }

      this.name = "";
      this.price = "";
      this.editingId = null;

      this.load();
    },

    async remove(id) {
      await api.delete(`/products/${id}`);
      this.load();
    },
  },
};
</script>
