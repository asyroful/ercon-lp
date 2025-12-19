import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getHomeData = async () => {
  // try {
  //   const response = await axios.get(`${getUrl}/home`);
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  
  return {
    "backgrounds": [
      {
        "type": "image",
        "path": "home/backgrounds/01KCES0VWX4D2QG381KH8Q9VA5.jpg"
      },
      {
        "type": "image",
        "path": "home/backgrounds/01KCES0VX0K2CK1VQ1YZT4VEVC.jpg"
      }
    ],
    "company_images": [
      "https://antiquewhite-bear-495518.hostingersite.com/storage/company/2/images/01KAC3645BDMB96RPJYRM66FVH.jpg",
      "https://antiquewhite-bear-495518.hostingersite.com/storage/company/2/images/01KAC3645A6QB1YEQQP87PY2ZN.jpg",
      "https://antiquewhite-bear-495518.hostingersite.com/storage/company/3/images/01KAC38DBNF6G7B3XDC0244SVW.jpg",
      "https://antiquewhite-bear-495518.hostingersite.com/storage/company/3/images/01KAC38DBRPW70J0YNV9SS87WW.jpg",
      "https://antiquewhite-bear-495518.hostingersite.com/storage/company/4/images/01KAC39XSGHZ1EA7NCSPY8HY2T.jpg",
      "https://antiquewhite-bear-495518.hostingersite.com/storage/company/4/images/01KAC39XSJMFBB0W564D2G59A7.jpg"
    ],
    "projects": [
      {
        "id": "BgDxgO",
        "name": "Biomedical Campus",
        "summary": "BAS integrated with e-Magic to monitor 40 AHUs, power, temperature, humidity and plumbing—improving building efficiency, comfort, and operational reliability.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/5/images/01KCEMBK02H29XXAZ10BMZ62E5.jpg"
      },
      {
        "id": "2Rq7rE",
        "name": "Menara Syariah PIK II",
        "summary": "HVAC BAS integrated with pumps, electrical panels, and lighting for energy efficiency and centralized control.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/9/images/01KCEMNS3Q0XTM8385AFZH02Z0.jpg"
      },
      {
        "id": "jRb9gv",
        "name": "Living World Grand Wisata",
        "summary": "BAS manages HVAC, CO₂, fans, water level, genset, and electrical monitoring for efficient mall operations.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/12/images/01KCEMW9341CR4MVKSQ2EQ387F.jpg"
      },
      {
        "id": "DR4nrn",
        "name": "Tzu Chi Hospital",
        "summary": "BAS HVAC with isolation room control to meet modern hospital safety and health standards.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/18/images/01KCETTN5K3KV4YZE8YNMC09AY.jpg"
      },
      {
        "id": "OJL7Ra",
        "name": "Bytedance - Office Jakarta",
        "summary": "IAQ control integrated with BAS to maintain air quality and energy efficiency in workspaces.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/19/images/01KCETVY1VT7KK80B3A5EXBPDK.jpg"
      },
      {
        "id": "LrXMgm",
        "name": "Merck Sharp & Dohme (MSD)",
        "summary": "Our scope of work includes supplying and installing ACMV systems, electrical installations, and fire protection works.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/24/images/01KCEV2AP1VY4GJ9Z107FCFQJ9.jpg"
      },
      {
        "id": "QRMPgX",
        "name": "Hermès Plaza Indonesia",
        "summary": "Our scope of work includes ACMV, electrical, UPS, and access control systems.",
        "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/project/33/images/01KCEVFTS9C8S2H1AQXXJTNP4G.jpg"
      }
    ]
  };
};
