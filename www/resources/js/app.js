import './bootstrap'

document.addEventListener("DOMContentLoaded", async () => {


   let receiverId = null
   let userId = window.userId

   const users = await fetch('/users').then(r => r.json())

   const oldMessages = await fetch('/messages').then(r => r.json())

   oldMessages.forEach(m => {
      addMessage(m)
   })

   users.forEach(u => {
      let li = document.createElement('li')
      li.innerText = u.name
      li.className = "p-2 border rounded cursor-pointer hover:bg-gray-100"
      li.onclick = () => {
         receiverId = u.id;
         document.querySelectorAll('#users li').forEach(el => el.classList.remove('bg-blue-100'));
         li.classList.add('bg-blue-100');
      };

      document.getElementById('users').appendChild(li)
   })

   sendBtn.addEventListener('click', async () => {

      const textInput = document.getElementById('text');
      const text = textInput.value.trim();

      if (!receiverId || !text) {
         alert("Please select a user AND enter a message!");

         textInput.value = '';
         receiverId = null;

         document.querySelectorAll('#users li').forEach(el => el.classList.remove('bg-blue-100'));

         return;
      }


      const response = await fetch('/send', {
         method: 'POST',
         headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
         },
         body: JSON.stringify({
            receiver_id: receiverId,
            text: text
         })
      });

      if (response.ok) {
         textInput.value = '';
         receiverId = null;

         document.querySelectorAll('#users li').forEach(el => {
            el.classList.remove('bg-blue-100');
         });

         console.log('Message sent and form cleared!');
      } else {
         alert("Failed to send message. Please try again.");
      }


   })

   window.Echo.private(`chat.${userId}`)
      .listen('MessageSent', (e) => {
         console.log('EVENT:', e)
         addMessage(e)
      })

   function addMessage(m) {

      let div = document.createElement('div')

      div.innerText = m.sender_id + " → " + m.receiver_id + ": " + m.text

      document.getElementById('messages').appendChild(div)

   }

})