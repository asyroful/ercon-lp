import axios from 'axios';
import { getUrl } from '@/utils/formatter';
import { useProductStore } from '@/stores/product';

export const getSolutions = async () => {
  const productStore = useProductStore();
  // try {
  //   const response = await axios.get(`${getUrl}/products/solutions`);
  //   productStore.setSolutions(response.data);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  const data = [
    {
      "slug": "building_automation_system",
      "name": "Building Automation System",
      "description": "<p>Integrates control of HVAC, lighting, power, and security to improve energy efficiency and building operations.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/3/image/01KCEXA9GEVWFXZMGG6992T6FA.jpg",
      "brands": [
        {
          "slug": "automated-logic",
          "name": "Automated Logic",
          "short_desc": "Smarter Buildings Made Simple",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCENXP7Y5TD5W6XPVJYJ172V.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCENXP80K2SHPVBYB7BQTKT0.jpg"
        }
      ]
    },
    {
      "slug": "access_control_system",
      "name": "Access Control System",
      "description": "<p>Manages and restricts entry to secured areas using cards, PINs, biometrics, or mobile credentials.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/6/image/01KCEXC63RDKZJA12JEJ8K8NBH.jpg",
      "brands": [
        {
          "slug": "dnake",
          "name": "DNAKE",
          "short_desc": "Smart, Simple, and Affordable Access Control",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/5/logo/01KCN2AG9T4RA7FCK04GZW3D7F.png",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/5/images/01KCN2AG9V40B3N3NTSR6D091Q.jpg"
        },
        {
          "slug": "fdi",
          "name": "FDI",
          "short_desc": "Expert in Access Management Systems",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEPWH90FJ1NG21DKTHBS6CJ.png",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEPWH926Q8QY4A6Q6SW5BNP.jpg"
        },
        {
          "slug": "innerrange",
          "name": "Innerrange",
          "short_desc": "Manufacturer of unified Video, Access and Security Systems.",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEQ2W7DH8CBVQN70SRH24WT.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEQ2W7EF4YT1YR7ZV7SQR8K.jpg"
        },
        {
          "slug": "test",
          "name": "test",
          "short_desc": "test 2",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCPB2AQH7Y4DV68D4E4N7N6F.jpg",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCPB2AQKVEV65B1SEZXSPMPB.jpg"
        },
        {
          "slug": "test-1",
          "name": "test 1",
          "short_desc": "test",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCRMMFE1QG8J3W7EW665M2B5.jpg",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCRMMFE3FJ3XEAGNP20AZ022.jpg"
        }
      ]
    },
    {
      "slug": "intercom_system",
      "name": "Intercom System",
      "description": "<p>Enables two-way voice or video communication between rooms or entry points for security and convenience.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/7/image/01KCEXCSCWKMAMB41N4EJEN697.jpg",
      "brands": [
        {
          "slug": "bas-ip",
          "name": "BAS IP",
          "short_desc": "Best IP Intercom System with No Limits",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCENQYQFER92XJVDZYA6YS68.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCENQYQJDM87E33VPG508WMQ.jpg"
        },
        {
          "slug": "dnake-intercom",
          "name": "DNAKE (Intercom)",
          "short_desc": "Easy and smart communication, security, and modern way of intercom system with affordable cost.",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/4/logo/01KCEPBVPQDWNXZJ10BZ4V5EPP.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/4/images/01KCEPBVPVH7X0F4Y1XVTX7TG6.jpg"
        }
      ]
    },
    {
      "slug": "ethernet_switch",
      "name": "Ethernet Switch",
      "description": "<p>Connects multiple network devices to enable fast, reliable communication and data transfer within a local network via IP.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/8/image/01KCEXDD4MVZWDE6XXQSX9CE5Z.jpg",
      "brands": [
        {
          "slug": "ewind",
          "name": "EWIND",
          "short_desc": "Innovative PoE Switch and Network Equipment Provider",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEPTG68XPBYVP5F63QEM7YV.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEPTG6AJGSX7H4YYCBTMZYH.jpg"
        }
      ]
    },
    {
      "slug": "smart_home_system",
      "name": "Smart Home System",
      "description": "<p>Automates home functions like lighting, climate, and security, allowing remote control via mobile or voice assistant.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/4/image/01KCEXAWH29BMS8B3CBNXMPQNJ.jpg",
      "brands": [
        {
          "slug": "dnake-smart-home",
          "name": "DNAKE (Smart Home)",
          "short_desc": "Enjoy seamless home management with our all-in-one security and smart intercom.",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEPQZN3YKMTPVEBHKA2DJ53.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEPQZN6D1093STMSV2PK2Z8.jpg"
        }
      ]
    },
    {
      "slug": "fire_alarm_system",
      "name": "Fire Alarm System",
      "description": "<p>Detects fire, smoke &amp; heat, triggering alarms and notifications to ensure safety and enable quick evacuation.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/1/image/01KCEX8X4D19PXTHNGEG4TNHAZ.jpg",
      "brands": [
        {
          "slug": "nittan",
          "name": "Nittan",
          "short_desc": "Innovative, reliable global fire protection.",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEQ1HVQJQX91J6PQPPD105P.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEQ1HVSPSZN5EXX3FBASFPV.jpg"
        }
      ]
    },
    {
      "slug": "public_address_system",
      "name": "Public Address System",
      "description": "<p>Delivers announcements or emergency messages clearly throughout buildings or public spaces using speakers and amplifiers.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/5/image/01KCEXBFNWPPENJXDVDH6HMTNA.jpg",
      "brands": [
        {
          "slug": "amperes",
          "name": "Amperes",
          "short_desc": "Premium Public Address System with Better Value",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEP2J7APPM1P8P4HJACNNHE.webp",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEP2J7D1E3R14697AADKA50.jpg"
        }
      ]
    },
    {
      "slug": "barrier_system",
      "name": "Barrier System",
      "description": "<p>Controls vehicle access &amp; Pedestrian at entry and exit points using automatic or manual barriers for security management.</p>",
      "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/2/image/01KCEX9EQWAS1GWCK6P4YC7QGD.jpg",
      "brands": [
        {
          "slug": "magnetic-auto-control",
          "name": "Magnetic Auto Control",
          "short_desc": "Access Systems That Take You Further",
          "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEPZWDX9K3RQABQAXCKR2P0.png",
          "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEPZWDZRB3FB6AGYA2XKPTE.jpg"
        }
      ]
    }
  ];
  
  productStore.addSolutions(data);
  return { data };
};

export const getSolutionsByCompany = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/product/solutions`, {
      params: { company: companySlug }
    });
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getSolutionDetails = async (slug) => {
  // try {
  //   const response = await axios.get(`${getUrl}/product/solutions/${slug}`);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return {
      // "data": {
      //     "slug": "fire_alarm_system",
      //     "name": "Fire Alarm System",
      //     "description": "<p>Detects fire, smoke &amp; heat, triggering alarms and notifications to ensure safety and enable quick evacuation.</p>",
      //     "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/1/image/01KCEX8X4D19PXTHNGEG4TNHAZ.jpg",
      //     "brands": [
      //         {
      //             "slug": "nittan",
      //             "name": "Nittan",
      //             "short_desc": "Innovative, reliable global fire protection.",
      //             "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEQ1HVQJQX91J6PQPPD105P.webp",
      //             "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEQ1HVSPSZN5EXX3FBASFPV.jpg"
      //         }
      //     ]
      // },
      // "featured_projects": [
      //     {
      //         "id": "xJ10Rk",
      //         "name": "Eastvara",
      //         "summary": "Unified BAS, billing, electrical control, genset, and fire alarm system to enhance operational efficiency and building management.",
      //         "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/6/images/01KCEMF6N8115YHMF7MAX61WJV.jpg"
      //     }
      // ]
        "data": {
            "slug": "barrier_system",
            "name": "Barrier System",
            "description": "<p>Controls vehicle access &amp; Pedestrian at entry and exit points using automatic or manual barriers for security management.</p>",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/solutions/2/image/01KCEX9EQWAS1GWCK6P4YC7QGD.jpg",
            "brands": [
                {
                    "slug": "magnetic-auto-control",
                    "name": "Magnetic Auto Control",
                    "short_desc": "Access Systems That Take You Further",
                    "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/logo/01KCEPZWDX9K3RQABQAXCKR2P0.png",
                    "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/product/brands/tmp/images/01KCEPZWDZRB3FB6AGYA2XKPTE.jpg"
                }
            ]
        },
        "featured_projects": [
            {
                "id": "bRPVry",
                "name": "Tower Ekki Podomoro Golf View",
                "summary": "Access system with pedestrian gates for resident security with centralized control and automatic activity logging.",
                "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/14/images/01KCEN25RKN5GK8Z0B8YW1TQVV.jpg"
            },
            {
                "id": "BgvWR0",
                "name": "Puri Matahari ",
                "summary": "BAS for lighting, pump control, sensors, kWh meters and security systems for safe and energy-efficient building management.",
                "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/15/images/01KCEN4MHETJHM1VSX8AN60J90.jpg"
            }
        ]
  }
};

export const getBrandDetails = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/product/brands/${slug}`);
    return response.data;
  } catch (error) {
    throw error;
  }
};

export const getLineDetails = async (id) => {
  try {
    const response = await axios.get(`${getUrl}/product/lines/${id}`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getProductLists = async (params) => {
  try {
    const response = await axios.get(`${getUrl}/product/lists`, {
      params,
    });

    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getDetails = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/product/detail/${slug}`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
