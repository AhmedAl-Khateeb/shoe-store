import { Link } from "react-router-dom";

export default function Navbar() {
    return (
        <nav
            style={{
                padding: "10px",
                background: "#eee",
                display: "flex",
                gap: "10px"
            }}
        >
            <Link to="/">Home</Link>
            <Link to="/about-us">About</Link>
        </nav>
    );
}