import React, { useState } from "react";

function App() {
  // 1 & 5: useState + persist using localStorage
  const [theme, setTheme] = useState(
    localStorage.getItem("theme") || "light"
  );

  // Toggle theme
  const toggleTheme = () => 
  {
    const newTheme = theme === "light" ? "dark" : "light";
    setTheme(newTheme);
    localStorage.setItem("theme", newTheme);
  };

  // 3: Dynamic styles
  const styles = 
  {
    backgroundColor: theme === "light" ? "white" : "#222",
    color: theme === "light" ? "black" : "white",
    height: "100vh",
    display: "flex",
    flexDirection: "column",
    justifyContent: "center",
    alignItems: "center"
  };

  return (
    <div style={styles}>
      <h2>{theme.toUpperCase()} MODE</h2>

      {/* 1: Toggle Button */}
      <button onClick={toggleTheme}>
        Toggle Theme
      </button>
    </div>
  );
}

export default App;