// ================= YOGA APP JS =================

// Yoga Instructors (instead of gym trainers)
const instructors = [
  {id:1,name:"Anita Sharma",title:"Hatha Yoga Instructor",img:"images/yoga1.jpg",bio:"Focus on breathing, relaxation and beginner poses."},
  {id:2,name:"Rahul Verma",title:"Vinyasa Flow Expert",img:"images/yoga2.jpg",bio:"Dynamic yoga sessions connecting breath with movement."},
  {id:3,name:"Meera Patel",title:"Meditation & Mindfulness Coach",img:"images/yoga3.jpg",bio:"Guided meditation for stress relief and clarity."}
];

// Testimonials (Yoga based)
const testimonials = [
  {text:'"Yoga Studio helped me reduce stress and improve flexibility." – Emma R.'},
  {text:'"Best yoga classes in Sydney! Very peaceful environment." – Mark T.'},
  {text:'"Meditation sessions improved my focus and mental health." – Anna P.'}
];

// Set current year automatically
document.querySelectorAll('[id^="year"]').forEach(el => {
  el.textContent = new Date().getFullYear();
});

// Mobile menu toggle
document.querySelectorAll('#mobile-toggle').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    const nav = document.querySelector('.nav');
    if(nav){
      nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
    }
  });
});

// ================= RENDER INSTRUCTORS =================
function renderInstructors(containerId){
  const container = document.getElementById(containerId);
  if(!container) return;

  container.innerHTML = '';

  instructors.forEach(i=>{
    const card = document.createElement('div');
    card.className = 'trainer-card';

    card.innerHTML = `
      <img src="${i.img}" alt="${i.name}">
      <h3>${i.name}</h3>
      <p>${i.title}</p>
      <p class="muted">${i.bio}</p>
    `;

    container.appendChild(card);
  });
}

// Load instructors
renderInstructors('home-trainers');
renderInstructors('trainers-grid');

// ================= SEARCH =================
const searchInput = document.getElementById('trainer-search');

if(searchInput){
  searchInput.addEventListener('input', e=>{
    const q = e.target.value.toLowerCase();
    const grid = document.getElementById('trainers-grid');
    grid.innerHTML = '';

    instructors
      .filter(i => i.name.toLowerCase().includes(q) || i.title.toLowerCase().includes(q))
      .forEach(i=>{
        const card = document.createElement('div');
        card.className = 'trainer-card';

        card.innerHTML = `
          <img src="${i.img}" alt="${i.name}">
          <h3>${i.name}</h3>
          <p>${i.title}</p>
          <p class="muted">${i.bio}</p>
        `;

        grid.appendChild(card);
      });
  });
}

// ================= TESTIMONIALS =================
let testIndex = 0;

function showTestimonial(index){
  const wrap = document.getElementById('testimonial-wrap');
  if(!wrap) return;
  wrap.textContent = testimonials[index].text;
}

document.getElementById('prev-test')?.addEventListener('click', ()=>{
  testIndex = (testIndex - 1 + testimonials.length) % testimonials.length;
  showTestimonial(testIndex);
});

document.getElementById('next-test')?.addEventListener('click', ()=>{
  testIndex = (testIndex + 1) % testimonials.length;
  showTestimonial(testIndex);
});

showTestimonial(testIndex);

// ================= SIMPLE FORM VALIDATION =================

// Contact form (frontend validation only)
const contactForm = document.getElementById('contact-form');

if(contactForm){
  contactForm.addEventListener('submit', e=>{
    const name = document.getElementById('contact-name')?.value.trim();
    const email = document.getElementById('contact-email')?.value.trim();
    const message = document.getElementById('contact-message')?.value.trim();

    if(!name || !email || !message){
      alert("Please fill all fields.");
      e.preventDefault();
    }
  });
}

// ================= NAV ACTIVE =================
document.querySelectorAll('.nav-link').forEach(link=>{
  if(location.pathname.endsWith(link.getAttribute('href'))){
    link.classList.add('active');
  }
});