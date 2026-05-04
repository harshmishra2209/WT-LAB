import React, { useState, useEffect } from "react";

function App() {
  // 2: Store current time
  const [time, setTime] = useState(new Date());
  const [running, setRunning] = useState(true);

  // 3: Update every second
  useEffect(() => {
    if (!running) return;

    const interval = setInterval(() => {
      setTime(new Date());
    }, 1000);

    return () => clearInterval(interval); // cleanup
  }, [running]);

  // 4: Format HH:MM:SS
  const formatTime = (date) => {
    let h = String(date.getHours()).padStart(2, "0");
    let m = String(date.getMinutes()).padStart(2, "0");
    let s = String(date.getSeconds()).padStart(2, "0");
    return `${h}:${m}:${s}`;
  };

  return (
    <div style={{ textAlign: "center", marginTop: "100px" }}>
      <h1>{formatTime(time)}</h1>

      {/* 5: Start/Stop button */}
      <button onClick={() => setRunning(!running)}>
        {running ? "Stop" : "Start"}
      </button>
    </div>
  );
}

export default App;