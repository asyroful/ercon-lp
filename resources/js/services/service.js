import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getServices = async () => {
  try {
    const response = await axios.get(`${getUrl}/services`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getAllServices = async (withSubservice = false) => {
  // try {
  //   const response = await axios.get(`${getUrl}/services/all`, {
  //     params: { with_subservice: withSubservice }
  //   });
  //
  //   return response.data;
  // } catch (error) {
  //   throw error.response?.data?.message || error.message;
  // }
  return [
        {
            "slug": "epcon-prima-guna",
            "name": "EPCON PRIMA GUNA",
            "image": "https://antiquewhite-bear-495518.hostingersite.com/storage/company/1/images/01KABWS1VJ8PG6QKNZV6A0SWB6.jpg",
            "services": [
                {
                    "title": "Unified Expertise, Built on Experience",
                    "description": "EPCON delivers integrated engineering solutions across MEP fit-outs, ELV and ICT system integration, and product supply. Since its founding in 1995, our team of experienced professionals has maintained a strong commitment to quality, safety, and efficiency, providing seamless solutions that meet the technical, operational, and economic needs of our clients. Through collaboration, innovation, and reliability, EPCON has become a trusted partner for corporations, institutions, and developers alike."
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
                    "description": "We specializes in delivering advanced ELV and ICT system integration for modern buildings. With expertise in designing, implementing, and maintaining smart building systems, we ensure seamless connectivity, operational efficiency, and reliable performance across every project."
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
                    "description": "We provides high-quality ELV and ICT products as a trusted supplier and sole distributor. Leveraging strong vendor partnerships, we deliver reliable solutions that support our client’s integrated systems and enable modern, efficient building operations."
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
                    "description": "We deliver end-to-end MEP fit-out solutions, covering mechanical, electrical, and plumbing systems. With a commitment to quality, safety, and efficiency, we provide fully integrated building services that meet technical, operational, and economic requirements."
                }
            ]
        }
    ]
};
