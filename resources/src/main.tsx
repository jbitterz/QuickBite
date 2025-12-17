import { createRoot } from "react-dom/client";
import App from "./App.tsx";
import "./index.css";

// Add API configuration at the top
const API_BASE_URL = 'http://localhost/QuickBite/public/api';

export { API_BASE_URL };

createRoot(document.getElementById("root")!).render(<App />);
