import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getAboutUs = async () => {
  // try {
  //   const response = await axios.get(`${getUrl}/about-us`);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return {
      "vision": "<p>To be a highly respected company in Providing International Best Practice Solutions in Mechanical, Electrical, and Extra Low Voltage (ELV) Engineering Services.</p>",
      "mission": "<p>Delivering the most Optimum Value services for our customer using the highest standard of personal and professional integrity.</p>",
      "services": [
          {
              "slug": "epcon-prima-guna",
              "name": "EPCON PRIMA GUNA",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/company/1/images/01KABWS1VJ8PG6QKNZV6A0SWB6.jpg",
              "services": [
                  {
                      "title": "Unified Expertise, Built on Experience",
                      "description": "EPCON delivers integrated engineering solutions across MEP fit-outs, ELV and ICT system integration, and product supply. Since its founding in 1995, our team of experienced professionals has maintained a strong commitment to quality, safety, and efficiency, providing seamless solutions that meet the technical, operational, and economic needs of our clients. Through collaboration, innovation, and reliability, EPCON has become a trusted partner for corporations, institutions, and developers alike.",
                      "subservices": []
                  }
              ]
          },
          {
              "slug": "epcon-multi-guna",
              "name": "EPCON MULTI GUNA",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/company/2/images/01KABWV2JZ33QT8YBM3HJYG33Z.jpg",
              "services": [
                  {
                      "title": "System Integrator For ELV in Commercial Building",
                      "description": "We specializes in delivering advanced ELV and ICT system integration for modern buildings. With expertise in designing, implementing, and maintaining smart building systems, we ensure seamless connectivity, operational efficiency, and reliable performance across every project.",
                      "subservices": [
                          {
                              "title": "Design",
                              "description": "We provide design services covering feasibility studies, planning, and detailed design with value engineering to ensure efficiency and optimal results."
                          },
                          {
                              "title": "Build",
                              "description": "We handle installation, system retrofit, supervision, programming, and testing with strict quality assurance for reliable performance."
                          }
                      ]
                  }
              ]
          },
          {
              "slug": "epcon-mitra-guna",
              "name": "EPCON MITRA GUNA",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/company/3/images/01KABX73K5XSY6YRYDRMCY2PXY.png",
              "services": [
                  {
                      "title": "Sole Distributor & Product Supplier for ELV & ICT",
                      "description": "We provides high-quality ELV and ICT products as a trusted supplier and sole distributor. Leveraging strong vendor partnerships, we deliver reliable solutions that support our client’s integrated systems and enable modern, efficient building operations.",
                      "subservices": [
                          {
                              "title": "Supply",
                              "description": "We supply products and systems as the sole agent distributor in Indonesia, including reliable spare parts support."
                          },
                          {
                              "title": "Maintenance",
                              "description": "We provide comprehensive and preventive maintenance, on-call services, and engineering or energy audits to ensure system reliability and efficiency."
                          }
                      ]
                  }
              ]
          },
          {
              "slug": "epcon-graha-guna",
              "name": "EPCON GRAHA GUNA",
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/company/4/images/01KABX4VVQ8GHJ1AW71NRSHZ1N.jpg",
              "services": [
                  {
                      "title": "MEP Fit-Out Contractor",
                      "description": "We deliver end-to-end MEP fit-out solutions, covering mechanical, electrical, and plumbing systems. With a commitment to quality, safety, and efficiency, we provide fully integrated building services that meet technical, operational, and economic requirements.",
                      "subservices": [
                          {
                              "title": "Feasibility Studies",
                              "description": "Evaluate technical viability and cost efficiency to ensure each project is feasible, optimized, and aligned with client objectives."
                          },
                          {
                              "title": "System Integration",
                              "description": "Integrate MEP systems seamlessly to ensure reliable operation, coordination, and optimal building performance."
                          },
                          {
                              "title": "Planning & Scheme Design",
                              "description": "Develop detailed MEP plans and system designs that balance performance, compliance, and constructability."
                          },
                          {
                              "title": "Construction & Installation",
                              "description": "Execute precise MEP construction and installation with strict adherence to quality, safety, and project timelines."
                          },
                          {
                              "title": "Inspection & Testing",
                              "description": "Conduct thorough inspections and system testing to verify performance, safety, and regulatory compliance."
                          },
                          {
                              "title": "Quality Assurance",
                              "description": "Maintain consistent quality through rigorous standards, controls, and continuous oversight across all project stages."
                          }
                      ]
                  }
              ]
          }
      ],
      "journeys": [
          {
              "title": "PT Epcon Prima Guna was established",
              "description": "Founded in 1995, EPCON Prima Guna began as a mechanical, electrical, and plumbing (MEP) contractor delivering quality engineering. Today, it stands as the EPCON Group’s holding company, guiding strategic growth and supporting all business units.",
              "year": 1995,
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/journeys/01KABXKQNSM8PH3B3E815SNQM8.jpg"
          },
          {
              "title": "PT Epcon Multi Guna was established",
              "description": "Established in 2001, EPCON Multi Guna is a professional ELV and ICT System Integrator delivering end-to-end solutions for Building Automation, Data Center Monitoring, and Security Systems. With strong engineering expertise, it ensures seamless, efficient, and reliable operations.",
              "year": 2001,
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/journeys/01KABXMVD3ZN7Z05A7VM1AYEVB.jpg"
          },
          {
              "title": "PT Epcon Mitra Guna was established",
              "description": "EPCON Mitra Guna, founded in 2001, is a trusted ELV and ICT technology provider offering intelligent, secure, and scalable solutions. Focused on performance and reliability, the company supports businesses with high-quality products that enhance safety, connectivity, and automation.",
              "year": 2001,
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/journeys/01KABXV6A06CQT79H0FAJTDT6R.png"
          },
          {
              "title": "PT Epcon Graha Guna was established",
              "description": "Since 2005, EPCON Graha Guna has delivered leading MEP fit-out services for commercial and industrial environments. The company provides expert engineering, precise installation, and reliable project execution to create functional, efficient, and well-built spaces.",
              "year": 2005,
              "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/journeys/01KABXVV00PS13SW835KREE51F.jpg"
          }
      ]
  }
};

export const getClients = async (companySlug) => {
  // try {
  //   const response = await axios.get(`${getUrl}/about-us/clients`, {
  //     params: { company: companySlug }
  //   });
  //
  //   return response.data.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return [
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4D34PPC4216Q07352BHCQ.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4F602Y9V6GTV3NV3PRQ66.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4FQ4GGZNPEG8N832FC4YX.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4G4PM8KZ1D4WP81VJZ0R8.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4GJZ8H68D2CMTDTY31GEB.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4HN53VK0VR0XFZXQ8G0GG.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4J971TE28KXP36ZMHCNVW.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4JRXD9N68VYBTECR5VARC.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4M292WRG4E0SBY3RQ149R.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4ME637BNRPQGY1VZMGVT4.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4NHKCYYYXZDRJ1SXE2WXX.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4P958HP03Q8M5NV2MTGZZ.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4PR7WMKP1M8TMNPXW8KWJ.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4QBGPWR1C2KMDCAZ13N7A.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4R9H8A68J53RGKAXT09X1.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4RY2HCDMGG70KN7D8ZB22.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4SGK18Z55Y7VANJJW6MVH.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4TMWS9JBVMG4H06X2DJ8T.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4V6FGAWWV944QW85E81WC.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4WJ3M9252MKKSCWDKW0HY.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4X49DQA1HRBFEK3495QY2.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4XJ1DPVF8BWW5C94WYRVB.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC4Y8BE7DJWPYTVMHHFF8RZ.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KCES7Q77GVE08MDNE4YPK179.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5064VBBF5ZB72A6JRZFMM.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC50QPWXSAKKY3R3AM0W4Z2.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC51M3N5K0R5JJDBN3X7P8P.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC520T7WZ5FP7XQNYZ12R8P.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC52ET0E690572BB3K37VWD.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC539ER85GWD41QM3083EQ1.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC53TGXQZWS7MJDQ32E2YP0.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC54QPFM9965EZZZ6JERXAB.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC558YMGBTADE06WZGXDETE.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC562X0PEETJRPGEFM754NJ.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC56HJSJTPAY9VB1RQK5T9Q.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC56ZXGT8XX9D2240KVR4XQ.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC57MNVZNPAHNNRHS3R9PPW.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC585H17AVY8VA6BM4WRTJT.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC58WYAPNJPK16PREQD0WDM.png",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC59E8RF495VGN55RAYFN2T.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5A56Q3XFQYY16MZQP2ZCS.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5ANX51Q1CS3N3MQE4GFWH.webp",
    "https://antiquewhite-bear-495518.hostingersite.com/storage/clients/01KAC5BE5XJ6HJS7GK73R1KF22.webp"
  ];
};

export const getPartners = async (companySlug) => {
  // try {
  //   const response = await axios.get(`${getUrl}/about-us/partners`, {
  //     params: { company: companySlug }
  //   });

  //   return response.data.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return [
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5V4MXKV08ASBHVGKES6XKE.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5V5A2XGMHPA8HZRY9T5WQZ.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5Y32BPB6B6RH20M290KQJH.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5Y52QJSCGGYHY4VM97EE93.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YHJ1KK4BFP7JZFGN1B0RP.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YJ03HH0SGQMHSJ560Y0XN.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YJM7594J5EYC2D7Y69F1D.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YK232TFTJ1V9ZRFKGQE55.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YKPBSTAQ0NR7JXE0TEPWW.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YM85NXK9H5F1BDQFSA1FY.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YN1CW81JD32N1DVKV70JB.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YNK8H2J4G2XEE62NETW2V.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YP6BY0H4WFJQTNZCEYGNR.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YPK4QCZG85W67K6FRJ8J6.png"
        },
        {
            "description": null,
            "logo": "https://antiquewhite-bear-495518.hostingersite.com/storage/partners/01KA5YQ2HQCVRC2XEHWSFZCB7F.png"
        }
    ]
};

export const getAchievements = async (companySlug) => {
  // try {
  //   const response = await axios.get(`${getUrl}/about-us/achievements`, {
  //     params: { company: companySlug }
  //   });

  //   return response.data.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  {
    return [
        {
            "title": "2020 Regional Project of The Year",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCR04TPTA1RNBG2HQQ35JSMV.png"
        },
        {
            "title": "2025 Outstanding Peformance",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KA64H3ZT40BHE6ZMK98NC6YZ.png"
        },
        {
            "title": "ISO CERTIFICATE 9001: 2015",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCESCF0KC5QZYZHF0FV15EJV.png"
        },
        {
            "title": "ISO CERTIFICATE 37001: 2016",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCESDEH3WP1XRS2NZPAAHRJF.jpg"
        },
        {
            "title": "2023 JLL Pinnacle Award",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCESF4VF536A126YM51RJBKF.jpg"
        },
        {
            "title": "Reference Letter (Hitamarga Tirta)",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCESG8TD976MPYXXTE5Y5GHJ.png"
        },
        {
            "title": "Reference Letter (Darya-Varia)",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCESH1ZPZ72QTMN4G397ATS8.png"
        },
        {
            "title": "2021 Regional Project of The Year",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/achievements/01KCR0BTC4BHEEEQYQ8AX6NGHS.png"
        }
    ]
}
};

export const getDocumentaries = async (tab, page) => {
  // try {
  //   const response = await axios.get(`${getUrl}/about-us/documentaries`, {
  //     params: { tab, page }
  //   });

  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
    return {
        "data": {
            "current_page": 1,
            "data": [
            {
                "description": "Independence Day 2024",
                "images": [
                    "documentaries/01KCESQBWPKYR0JBTF923N1K4X.jpg",
                    "documentaries/01KCESQBWRVTS2X5A6QP3CKTVS.jpg"
                ]
            },
            {
                "description": "Family Gathering 2023",
                "images": [
                    "documentaries/01KCESWXPJVCNG5K1R4ZMYASKZ.jpg",
                    "documentaries/01KCESWXPMV4TWSW82929WRCS8.jpg"
                ]
            },
            {
                "description": "Company Outing 2023",
                "images": [
                    "documentaries/01KCESXW2Y9JY1ZZ7W68HEM8GD.jpg"
                ]
            },
            {
                "description": "Company Outing 2019",
                "images": [
                    "documentaries/01KCESYNCQ4EF4B67GEFX3AAR1.jpg"
                ]
            },
            {
                "description": "EPCON Goes to Bali 2025",
                "images": [
                    "documentaries/01KCESZXXGVEBG1PA24KPN885H.jpg"
                ]
            },
            {
                "description": "Family Gathering 2023",
                "images": [
                    "documentaries/01KCET0M57SG8D54C43E885V8D.jpg"
                ]
            }
            ],
            "first_page_url": "https://antiquewhite-bear-495518.hostingersite.com/api/about-us/documentaries?page=1",
            "from": 1,
            "last_page": 1,
            "last_page_url": "https://antiquewhite-bear-495518.hostingersite.com/api/about-us/documentaries?page=1",
            "links": [
                {
                    "url": null,
                    "label": "&laquo; Previous",
                    "page": null,
                    "active": false
                },
                {
                    "url": "https://antiquewhite-bear-495518.hostingersite.com/api/about-us/documentaries?page=1",
                    "label": "1",
                    "page": 1,
                    "active": true
                },
                {
                    "url": null,
                    "label": "Next &raquo;",
                    "page": null,
                    "active": false
                }
            ],
            "next_page_url": null,
            "path": "https://antiquewhite-bear-495518.hostingersite.com/api/about-us/documentaries",
            "per_page": 10,
            "prev_page_url": null,
            "to": 6,
            "total": 6
        }
    }
};
