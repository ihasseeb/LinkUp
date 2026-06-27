/*
    WebSocket 
    Ratchet
*/

var message = document.getElementById("userMessage");

var conn = new WebSocket("ws://" + domain + ":8080?user_id=" + current_user_id);

conn.onopen = function (e) {
  console.log("Connection Established!");
};

conn.onmessage = function (e) {
  console.log("WebSocket Message Received:", e.data);
  if (isJSON(e.data)) {
    let data = JSON.parse(e.data);
    console.log("Parsed Data:", data);

    if (data.hasOwnProperty("message")) {
      // Only display message if it's from the currently selected user
      // The from_user_id tells us who sent the message
      console.log(
        "Message received from user " +
          data.from_user_id +
          ", currently selected: " +
          selectedUserId
      );

      if (!data.from_user_id || data.from_user_id == selectedUserId) {
        console.log("✓ Message will be displayed");
        addMessageToChatView(data.message, data.firstName, data.lastName);
      } else {
        console.warn(
          "❌ Message ignored - not from selected user. Message is from " +
            data.from_user_id +
            " but selected is " +
            selectedUserId
        );
      }
    } else if (data.hasOwnProperty("online")) {
      // All online Users
      console.log("Online users:", data.online);
      let users = data.online;
      users.forEach(addOnlineUser);
    } else if (data.hasOwnProperty("offline")) {
      // Set user to offline
      setOffline(data.offline);
    } else if (data.hasOwnProperty("type")) {
      // WebRTC msg - Only process if it's for us or has no user_id (backward compatibility)
      console.log(
        "WebRTC Signal received:",
        data.type,
        "from:",
        data.from_user_id,
        "target:",
        data.user_id
      );

      if (!data.hasOwnProperty("user_id") || data.user_id == current_user_id) {
        console.log("✓ WebRTC signal is for us, processing...");

        if (data.type == "offer") {
          console.log("📞 Incoming call from user:", data.from_user_id);

          // Auto-select the caller FIRST - before starting peerConnection!
          if (data.from_user_id && data.from_user_id != current_user_id) {
            selectedUserId = String(data.from_user_id);
            console.log(
              "✓ Auto-selected caller. selectedUserId is now:",
              selectedUserId
            );
          }

          // Now create answer with selectedUserId properly set
          createAnswer(data.offer);

          if (popupModal) {
            console.log("Showing video modal");
            popupModal.show();
          } else {
            console.warn("popupModal is not initialized!");
          }
        } else if (data.type == "answer") {
          console.log("📲 Received answer from user:", data.from_user_id);
          addAnswer(data.answer);
        } else if (data.type == "ice") {
          console.log(
            "❄️ Received ICE candidate from user:",
            data.from_user_id
          );
          addRemoteIceCandidate(data.ice);
        }
      } else {
        console.warn(
          "❌ WebRTC signal not for us. Signal target:",
          data.user_id,
          "Our ID:",
          current_user_id
        );
      }
    } else if (data.hasOwnProperty("camera")) {
      // Closing the Camera and Connection
      // Only close if message is for us
      if (!data.hasOwnProperty("user_id") || data.user_id == current_user_id) {
        if (popupModal) popupModal.hide();
      }
    }
  }
};

conn.onclose = function (e) {
  console.log("Connection is Closed!");
};

conn.onerror = function (error) {
  console.log(error);
  console.log("Error!: ", error.message);
};

function isJSON(str) {
  try {
    JSON.parse(str);
  } catch (e) {
    return false;
  }
  return true;
}
