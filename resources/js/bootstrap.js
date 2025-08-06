import { setupPlantProductForm } from "./components/plantsProductForm";

import axios from "axios";
window.axios = axios;

window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

setupPlantProductForm();
