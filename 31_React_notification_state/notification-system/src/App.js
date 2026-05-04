import React, { useState } from "react";
import { useSelector, useDispatch } from "react-redux";

function App() {
  const [text, setText] = useState("");
  const notifications = useSelector(state => state.notifications);
  const dispatch = useDispatch();

  const addNotification = () => {
    if (!text) return;
    dispatch({ type: "ADD_NOTIFICATION", payload: text });
    setText("");
  };

  return (
    <div style={{ padding: "20px" }}>
      <h2>Notification System</h2>

      {/* Input */}
      <input
        value={text}
        onChange={(e) => setText(e.target.value)}
        placeholder="Enter message"
      />

      <button onClick={addNotification}>Add</button>

      <hr />

      {/* 4: Display Notifications */}
      {notifications.map(n => (
        <div
          key={n.id}
          style={{
            background: "#eee",
            margin: "10px",
            padding: "10px"
          }}
        >
          {n.message}

          {/* 5: Dismiss */}
          <button
            onClick={() =>
              dispatch({ type: "REMOVE_NOTIFICATION", payload: n.id })
            }
            style={{ marginLeft: "10px" }}
          >
            X
          </button>
        </div>
      ))}
    </div>
  );
}

export default App;