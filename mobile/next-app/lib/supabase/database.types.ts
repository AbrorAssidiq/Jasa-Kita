export type Database = {
  public: {
    Tables: {
      profiles: {
        Row: {
          id: string;
          full_name: string;
          phone: string | null;
          location: string | null;
          role: "customer" | "provider" | "admin";
          created_at: string;
        };
        Insert: {
          id: string;
          full_name?: string;
          phone?: string | null;
          location?: string | null;
          role?: "customer" | "provider" | "admin";
          created_at?: string;
        };
        Update: {
          id?: string;
          full_name?: string;
          phone?: string | null;
          location?: string | null;
          role?: "customer" | "provider" | "admin";
          created_at?: string;
        };
        Relationships: [];
      };
      providers: {
        Row: {
          id: string;
          user_id: string;
          display_name: string;
          business_name: string | null;
          location: string | null;
          status: "pending" | "approved" | "rejected";
          created_at: string;
        };
        Insert: {
          id?: string;
          user_id: string;
          display_name: string;
          business_name?: string | null;
          location?: string | null;
          status?: "pending" | "approved" | "rejected";
          created_at?: string;
        };
        Update: {
          id?: string;
          user_id?: string;
          display_name?: string;
          business_name?: string | null;
          location?: string | null;
          status?: "pending" | "approved" | "rejected";
          created_at?: string;
        };
        Relationships: [
          {
            foreignKeyName: "providers_user_id_fkey";
            columns: ["user_id"];
            isOneToOne: true;
            referencedRelation: "profiles";
            referencedColumns: ["id"];
          },
        ];
      };
      categories: {
        Row: {
          id: string;
          name: string;
          slug: string;
          description: string | null;
          created_at: string;
        };
        Insert: {
          id?: string;
          name: string;
          slug: string;
          description?: string | null;
          created_at?: string;
        };
        Update: {
          id?: string;
          name?: string;
          slug?: string;
          description?: string | null;
          created_at?: string;
        };
        Relationships: [];
      };
      services: {
        Row: {
          id: string;
          provider_id: string;
          category_id: string | null;
          title: string;
          description: string | null;
          base_price: number;
          status: "draft" | "active" | "paused";
          created_at: string;
        };
        Insert: {
          id?: string;
          provider_id: string;
          category_id?: string | null;
          title: string;
          description?: string | null;
          base_price?: number;
          status?: "draft" | "active" | "paused";
          created_at?: string;
        };
        Update: {
          id?: string;
          provider_id?: string;
          category_id?: string | null;
          title?: string;
          description?: string | null;
          base_price?: number;
          status?: "draft" | "active" | "paused";
          created_at?: string;
        };
        Relationships: [
          {
            foreignKeyName: "services_category_id_fkey";
            columns: ["category_id"];
            isOneToOne: false;
            referencedRelation: "categories";
            referencedColumns: ["id"];
          },
          {
            foreignKeyName: "services_provider_id_fkey";
            columns: ["provider_id"];
            isOneToOne: false;
            referencedRelation: "providers";
            referencedColumns: ["id"];
          },
        ];
      };
      orders: {
        Row: {
          id: string;
          customer_id: string;
          provider_id: string;
          service_id: string;
          service_title: string;
          provider_name: string;
          provider_location: string | null;
          category_name: string | null;
          description: string;
          service_location: string;
          scheduled_for: string | null;
          total: number;
          status:
            | "waiting_provider"
            | "accepted"
            | "in_progress"
            | "completed"
            | "cancelled";
          created_at: string;
        };
        Insert: {
          id?: string;
          customer_id: string;
          provider_id: string;
          service_id: string;
          service_title?: string;
          provider_name?: string;
          provider_location?: string | null;
          category_name?: string | null;
          description: string;
          service_location: string;
          scheduled_for?: string | null;
          total: number;
          status?:
            | "waiting_provider"
            | "accepted"
            | "in_progress"
            | "completed"
            | "cancelled";
          created_at?: string;
        };
        Update: {
          id?: string;
          customer_id?: string;
          provider_id?: string;
          service_id?: string;
          service_title?: string;
          provider_name?: string;
          provider_location?: string | null;
          category_name?: string | null;
          description?: string;
          service_location?: string;
          scheduled_for?: string | null;
          total?: number;
          status?:
            | "waiting_provider"
            | "accepted"
            | "in_progress"
            | "completed"
            | "cancelled";
          created_at?: string;
        };
        Relationships: [
          {
            foreignKeyName: "orders_customer_id_fkey";
            columns: ["customer_id"];
            isOneToOne: false;
            referencedRelation: "profiles";
            referencedColumns: ["id"];
          },
          {
            foreignKeyName: "orders_provider_id_fkey";
            columns: ["provider_id"];
            isOneToOne: false;
            referencedRelation: "providers";
            referencedColumns: ["id"];
          },
          {
            foreignKeyName: "orders_service_id_fkey";
            columns: ["service_id"];
            isOneToOne: false;
            referencedRelation: "services";
            referencedColumns: ["id"];
          },
        ];
      };
      reviews: {
        Row: {
          id: string;
          order_id: string;
          customer_id: string;
          provider_id: string;
          rating: number;
          comment: string | null;
          created_at: string;
          updated_at: string;
        };
        Insert: {
          id?: string;
          order_id: string;
          customer_id: string;
          provider_id: string;
          rating: number;
          comment?: string | null;
          created_at?: string;
          updated_at?: string;
        };
        Update: {
          id?: string;
          order_id?: string;
          customer_id?: string;
          provider_id?: string;
          rating?: number;
          comment?: string | null;
          created_at?: string;
          updated_at?: string;
        };
        Relationships: [
          {
            foreignKeyName: "reviews_order_id_fkey";
            columns: ["order_id"];
            isOneToOne: true;
            referencedRelation: "orders";
            referencedColumns: ["id"];
          },
          {
            foreignKeyName: "reviews_customer_id_fkey";
            columns: ["customer_id"];
            isOneToOne: false;
            referencedRelation: "profiles";
            referencedColumns: ["id"];
          },
          {
            foreignKeyName: "reviews_provider_id_fkey";
            columns: ["provider_id"];
            isOneToOne: false;
            referencedRelation: "providers";
            referencedColumns: ["id"];
          },
        ];
      };
    };
    Views: Record<string, never>;
    Functions: {
      search_public_services: {
        Args: {
          p_search_term?: string;
          p_category_slug?: string | null;
        };
        Returns: {
          id: string;
          title: string;
          description: string | null;
          base_price: number;
          provider_id: string;
          display_name: string;
          business_name: string | null;
          provider_location: string | null;
          category_name: string | null;
          category_slug: string | null;
          rating_average: number | null;
          review_count: number;
          total_count: number;
        }[];
      };
      list_public_reviews: {
        Args: {
          p_limit?: number;
        };
        Returns: {
          id: string;
          provider_id: string;
          provider_name: string;
          reviewer_name: string;
          rating: number;
          comment: string;
          created_at: string;
        }[];
      };
    };
    Enums: Record<string, never>;
    CompositeTypes: Record<string, never>;
  };
};
