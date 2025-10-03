import { useState } from "react";
import Navbar from "./Navbar";
import { BrowserRouter as Router, Route, Routes } from "react-router-dom";
import MyProducts from "./MyProducts";
import NotRatedProducts from "./NotRatedProducts";
import Login from "./Login";
import SimilarUsers from "./SimilarUsers";
import AdminSettings from "./AdminSettings";

/**
 * The main component of the application, whiuch contains the routes to 
 * pages: /, /my-products, /login, /similar-users, /admin-settings and navbar.
 * @returns {JSX.Element} The component
 */
function App() {
    const [user, setUser] = useState( localStorage.getItem("user") ? JSON.parse(localStorage.getItem("user")) : {} );
    const [recalculated, setRecalculated] = useState(false);
    const [mainMetric, setMainMetric] = useState("spearman");
    const [settings, setSettings] = useState({});

    
    return (
        <Router>
            <Navbar user={user} setRecalculated={setRecalculated} setMainMetric={setMainMetric} />
            <Routes>
                <Route path="/" element={<NotRatedProducts user={user} recalculated={recalculated} mainMetric={mainMetric} setSettings={setSettings} settings={settings} />} />
                <Route
                    path="/my-products"
                    element={<MyProducts user={user} />}
                />
                <Route path="/login" element={<Login setUser={setUser} recalculated={recalculated} />} />
                <Route path="/similar-users" element={<SimilarUsers user={user} recalculated={recalculated}/>} />
                <Route path="/admin-settings" element={ <AdminSettings user={user} settings={settings} />} />
            </Routes>
        </Router>
    );
}

export default App;
