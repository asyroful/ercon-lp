import { createRouter, createWebHistory } from "vue-router";
import Home from "@/pages/Home.vue";
import AboutUs from "@/pages/AboutUs.vue";
import Company from "@/pages/Company.vue";
import Career from "@/pages/Career.vue";
import CareerDetail from "@/pages/CareerDetail.vue";
import Contact from "@/pages/Contact.vue";
import Services from "@/pages/Services.vue";
import ProductSolution from "@/pages/ProductSolution.vue";
import ProductBrand from "@/pages/ProductBrand.vue";
import ProductDetail from "@/pages/ProductDetail.vue";
import Project from "@/pages/Project.vue";
import ProjectDetail from "@/pages/ProjectDetail.vue";
import NotFound from "@/pages/NotFound.vue";

const routes = [
  {
    path: "/",
    name: "Home",
    component: Home,
  },
  {
    path: "/about-us",
    name: "AboutUs",
    component: AboutUs,
  },
  {
    path: "/sub-company/:slug",
    name: "Company",
    component: Company,
  },
  {
    path: "/careers",
    name: "Career",
    component: Career,
  },
  {
    path: "/careers/:slug",
    name: "CareerDetail",
    component: CareerDetail,
  },
  {
    path: "/contact",
    name: "Contact",
    component: Contact,
  },
  {
    path: "/services",
    name: "Services",
    component: Services,
  },
  {
    path: "/products/solution/:slug",
    name: "ProductSolution",
    component: ProductSolution,
  },
  {
    path: "/products/brand/:slug",
    name: "ProductBrand",
    component: ProductBrand,
  },
  {
    path: "/products/detail/:slug",
    name: "ProductDetail",
    component: ProductDetail,
  },
  {
    path: "/projects",
    name: "Project",
    component: Project,
  },
  {
    path: "/projects/detail/:id",
    name: "ProjectDetail",
    component: ProjectDetail,
  },
  {
    path: "/:pathMatch(.*)*",
    name: "NotFound",
    component: NotFound,
  }
];

export const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    } else {
      return { top: 0 }
    }
  }
});
