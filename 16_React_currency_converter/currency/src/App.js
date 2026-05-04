import React, { useState } from "react";

function App() {
  // State
  const [dollar, setDollar] = useState("");
  const [rupees, setRupees] = useState("");

  // Conversion rate (static)
  const rate = 93;

  // Convert function
  const convert = () => {
    if (!dollar) return;
    setRupees(dollar * rate);
  };

  return (
    <div style={{ textAlign: "center", marginTop: "100px" }}>
      <h2>Currency Converter</h2>

      {/* Input */}
      <input
        type="number"
        placeholder="Enter Dollars"
        value={dollar}
        onChange={(e) => setDollar(e.target.value)}
      />

      <br /><br />

      {/* Button */}
      <button onClick={convert}>Convert</button>

      <h3>Rupees: ₹{rupees}</h3>
    </div>
  );
}

export default App;