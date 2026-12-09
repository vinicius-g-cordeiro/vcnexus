/**
 * @brief Router for web application
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 * @version 1.0.0
 * @date 2026/08/29
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 */

import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "@/stores/authentication/authenticationStore";

const routes = [
  {
    path: "/",
    component: () => import("@/layouts/Guest.vue"),
    meta: {
      requiresGuest: true,
    },
    children: [
      {
        path: "",
        name: "home",
        component: () => import("@/views/Home.vue"),
        meta: {
          breadcrumbs: [],
          actions: [],
          title: "Home",
        },
      },
      {
        path: "login",
        name: "login",
        component: () => import("@/views/authentication/Login.vue"),
        meta: {
          breadcrumbs: [],
          actions: [],
          title: "Login",
        },
      },
    ],
  },
  {
    path: "/",
    component: () => import("@/layouts/Default.vue"),
    meta: {
      requiresAuth: true,
    },
    children: [
      {
        path: "",
        name: "home.auth",
        component: () => import("@/views/Home.vue"),
        meta: {
          breadcrumbs: [],
          actions: [],
          title: "Home",
        },
      },
      {
        path: "",
        name: "web.chat",
        component: () => import("@/views/chat/Chat.vue"),
        meta: {
          breadcrumbs: [],
          actions: [],
          title: "Chat",
        },
      },
      {
        path: "users",
        name: "users",
        children: [
          {
            path: "",
            name: "users.index",
            component: () => import("@/views/users/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "Users",
              requiredPermissions: ['users.view', 'users.create', 'users.edit'],
              optionalPermissions: ['documents.view', 'documents.create', 'documents.edit'],
            },
          },
          {
            path: "new",
            name: "users.create",
            component: () => import("@/views/users/New.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "New User",
            },
          },
          {
            path: "/user/:uuid",
            name: "users.edit",
            component: () => import("@/views/users/Edit.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "Edit User",
            },
          },
          {
            path: '/user/documents/:owner_type/:owner_uuid',
            name: 'users.documents',
            component: () => import('@/views/documents/List.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "User Documents",
              requiredPermissions: ['documents.view', 'documents.create', 'documents.edit'],
            }
          }
        ]
      },
      {
        path: "tenants",
        name: "tenants",
        meta: {
          requiresPermission: ['tenant.view', 'tenant.create', 'tenant.edit'],
        },
        children: [
          {
            path: "",
            name: "tenants.index",
            component: () => import("@/views/tenants/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "List Tenants",
            },
          },
          {
            path: 'new',
            name: "tenants.create",
            component: () => import("@/views/tenants/New.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "New Tenant",
            },
          },
          {
            path: "/edit/:uuid",
            name: "tenants.edit",
            component: () => import("@/views/tenants/Edit.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "Edit Tenant",
            },
          }
        ]
      },
      {
        path: "help",
        name: "help",
        children: [
          {
            path: "",
            name: 'help.view',
            component: () => import('@/views/help/Help.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "Help",
            },
          }
        ]
      },
      {
        path: 'documents',
        name: 'documents',
        meta: {
          requiresPermission: ['documents.view', 'documents.create', 'documents.edit'],
        },
        children: [
          {
            path: "",
            name: 'documents.index',
            component: () => import("@/views/documents/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'Documents',
            }
          },
          {
            path: 'new',
            name: 'documents.create',
            component: () => import('@/views/documents/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'Documents',
            }
          },
          {
            path: '/new/:owner_type/:owner_uuid',
            name: 'documents.create.user',
            component: () => import('@/views/documents/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'Documents',
            }
          },
          {
            path: '/edit/:uuid',
            name: 'documents.edit',
            component: () => import('@/views/documents/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'Documents',
            }
          }
        ]
      },
      {
        path: "approvals",
        name: "approvals",
        meta: {
          requiresPermission: ['approval.view', 'approval.create', 'approval.edit'],
        },
        children: [
          {
            path: '',
            name: 'approvals.view',
            component: () => import("@/views/approvals/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "List Approvals"
            }
          },
          {
            path: "new",
            name: 'approvals.create',
            component: () => import('@/views/approvals/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'New Approval Request'
            }
          },
          {
            path: 'workflows',
            name: 'approvals.workflow',
            meta: {
              requiresPermission: ['approval.workflow.view', 'approval.workflow.create', 'approval.workflow.edit'],
            },
            children: [
              {
                path: '',
                name: 'approvals.workflow.view',
                component: () => import('@/views/approvals/workflows/List.vue'),
                meta: {
                  breadcrumbs: [],
                  actions: [],
                  title: 'List Workflows',
                  requiresPermission: ['approval.workflow.view'],
                }
              },
              {
                path: 'new',
                name: 'approvals.workflow.create',
                component: () => import('@/views/approvals/workflows/New.vue'),
                meta: {
                  breadcrumbs: [],
                  actions: [],
                  title: 'New Workflow',
                  requiresPermission: ['approval.workflow.create']
                }
              }
            ]
          }
        ]
      },
      {
        path: "products",
        name: "products",
        meta: {
          requiresPermission: ['products.index', 'products.create', 'products.edit'],
        },
        children: [
          {
            path: '',
            name: 'products.index',
            component: () => import("@/views/products/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "List Products"
            }
          },
          {
            path: "new",
            name: 'products.create',
            component: () => import('@/views/products/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'New Product'
            }
          },
        ]
      },
      {
        path: "suppliers",
        name: "suppliers",
        meta: {
          requiresPermission: ['suppliers.index', 'suppliers.create', 'suppliers.edit'],
        },
        children: [
          {
            path: '',
            name: 'suppliers.index',
            component: () => import("@/views/suppliers/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "List Products"
            }
          },
          {
            path: "new",
            name: 'suppliers.create',
            component: () => import('@/views/suppliers/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'New Product'
            }
          },
        ]
      },
      {
        path: "orders",
        name: "orders",
        meta: {
          requiresPermission: ['orders.index', 'orders.create', 'orders.edit'],
        },
        children: [
          {
            path: '',
            name: 'orders.index',
            component: () => import("@/views/orders/List.vue"),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: "List Products"
            }
          },
          {
            path: "new",
            name: 'orders.create',
            component: () => import('@/views/orders/New.vue'),
            meta: {
              breadcrumbs: [],
              actions: [],
              title: 'New Product'
            }
          },
        ]
      }
    ],
  },

  {
    path: "/:pathMatch(.*)*",
    name: "not-found",
    component: () => import("@/views/errors/Error404.vue"),
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to, from) => {
  const authStore = useAuthStore();
  if(!authStore.hydration){
    await authStore.getAuthenticatedUser();
  }
  document.title = to.meta.title ? `${to.meta.title} - VCNexus` : "VCNexus";

  const isAuthenticated = authStore.isAuthenticated;
  const isSuperAdminAccount = authStore.isSuperAdmin;
  const requiresAuth = to.matched.some((r) => r.meta.requiresAuth);
  const requiresGuest = to.matched.some((r) => r.meta.requiresGuest);
  const requiresSuperAdmin = to.matched.some((r) => r.meta.requiresSuperAdmin);
  to.matched.some((r) => r.meta.requiresPermission);

  const requiresPermission = to.matched.some((r) => r.meta.requiredPermissions);

  if (requiresPermission === true && requiresAuth === true) {
    const requiredPermissions = to.matched
      .filter((route) => route.meta.requiredPermissions)
      .flatMap((route) => {
        const permission = route.meta.requiredPermissions;

        return Array.isArray(permission) ? permission : [permission];
      });

    if (authStore.hasPermissions(requiredPermissions) === false) {
      return { name: "home.auth" };
    }
  }



  if (requiresSuperAdmin && isSuperAdminAccount === false) {
    return { name: "home.auth" };
  }

  if (requiresAuth && !isAuthenticated) {
    return { name: "login", query: { redirect: to.fullPath } };
  }

  if (requiresGuest && isAuthenticated) {
    return { name: "home.auth" };
  }
});

export default router;
