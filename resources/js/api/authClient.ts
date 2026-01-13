import axios from "axios";

const api = axios.create({
  baseURL: "/api",
  headers: {
    Accept: "application/json",
  },
});

/**
 * Always sync token from localStorage
 */
function setAuthToken(token: string | null) {
  if (token) {
    api.defaults.headers.common.Authorization = `Bearer ${token}`;
  } else {
    delete api.defaults.headers.common.Authorization;
  }
}

// Initialize token on load
setAuthToken(localStorage.getItem("token"));

export const authClient = {
  async login(email: string, password: string) {
    const { data } = await api.post("/login", { email, password });

    localStorage.setItem("token", data.token);
    setAuthToken(data.token);

    return data.user;
  },

  async me() {
    try {
      const { data } = await api.get("/me");
      return data;
    } catch (error: any) {
      // Token invalid / expired / missing
      if (error.response?.status === 401) {
        localStorage.removeItem("token");
        setAuthToken(null);
        return null;
      }

      throw error;
    }
  },

  async logout() {
    try {
      await api.post("/logout"); // Laravel endpoint
    } catch (err) {
      console.error("Logout error", err);
    } finally {
      localStorage.removeItem("token");
      delete api.defaults.headers.common.Authorization;
      // optional: force reload to clear state
      window.location.href = "/"; 
    }
  },
};

export const apiClient = api;

