import { createRouter, createWebHistory } from 'vue-router'

import LandingPage from '@/views/LandingPage.vue'
import Category from '@/views/Admin/Category.vue'
import URLNotFound from '@/views/errors/URLNotFound.vue'
import Checklist from '@/views/User/Checklist.vue'
import Dashboard from '@/views/Admin/Dashboard.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: LandingPage,
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: Dashboard,
    },
    {
      path: '/categories',
      name: 'categories',
      component: Category,
    },
    {
      path: '/checklist',
      name: 'checklist',
      component: Checklist,
    },
    {
      // redirect 2 landing page
      path: '/:pathMatch(.*)*',
      redirect: '/'
    },  
    // {
    //   path: '/:pathMatch(.*)*', 
    //   name: 'URLNotFound',
    //   component: URLNotFound
    // }
  ],
})


export default router
